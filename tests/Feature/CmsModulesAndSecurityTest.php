<?php

namespace Tests\Feature;

use App\Models\AnalyticsSetting;
use App\Models\Faculty;
use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\User;
use App\Services\ActivityLogger;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Tests\TestCase;

class CmsModulesAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private Faculty $faculty;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->superAdmin = User::factory()->create(['is_active' => true, 'is_super_admin' => true]);
        $this->faculty = Faculty::factory()->create(['code' => 'CS', 'slug' => 'cs']);
    }

    public function test_news_sanitizes_xss_payloads_server_side_and_records_revisions(): void
    {
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/news', [
                'title_en' => 'Security Hardening Article',
                'title_ar' => 'مقال الأمان',
                'content_en' => '<p>Safe content</p><script>alert("xss")</script><img src="x" onerror="alert(1)">',
                'content_ar' => '<p>محتوى آمن</p><script>evil()</script>',
                'status' => 'published',
            ])
            ->assertRedirect();

        $news = News::query()->where('title_en', 'Security Hardening Article')->firstOrFail();
        $this->assertStringContainsString('Safe content', (string) $news->content_en);
        $this->assertStringNotContainsString('<script>', (string) $news->content_en);
        $this->assertStringNotContainsString('onerror', (string) $news->content_en);
        $this->assertSame(1, $news->revisions()->count());
    }

    public function test_page_builder_sections_and_hierarchical_menus_workflow(): void
    {
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/pages', [
                'title_en' => 'Admissions Guide',
                'title_ar' => 'دليل القبول',
                'status' => 'published',
            ])
            ->assertRedirect();

        $page = Page::query()->where('title_en', 'Admissions Guide')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/pages/'.$page->id.'/sections', [
                'type' => 'hero',
                'title_en' => 'Apply Now',
                'title_ar' => 'قدم الآن',
                'is_enabled' => 1,
            ])->assertRedirect();

        $this->assertSame(1, $page->sections()->count());

        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/menus', [
                'name_en' => 'Header Nav',
                'name_ar' => 'القائمة العلوية',
                'location' => 'primary_desktop',
            ])->assertRedirect();

        $menu = Menu::query()->where('name_en', 'Header Nav')->firstOrFail();
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/menus/'.$menu->id.'/items', [
                'label_en' => 'Admissions',
                'label_ar' => 'القبول',
                'type' => 'internal_page',
                'page_id' => $page->id,
                'target' => '_self',
            ])->assertRedirect();

        $this->assertSame(1, $menu->items()->count());

        // Test inline menu item update in visual navigation builder
        $menuItem = $menu->items()->firstOrFail();
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->put('/admin/menus/'.$menu->id.'/items/'.$menuItem->id, [
                'label_en' => 'Admissions & Aid',
                'label_ar' => 'القبول والمنح',
                'type' => 'custom_url',
                'url_en' => '/admissions-aid',
                'url_ar' => '/ar/admissions-aid',
                'target' => '_self',
                'is_active' => 1,
            ])->assertRedirect();

        $this->assertSame('Admissions & Aid', $menuItem->fresh()->label_en);
    }

    public function test_media_library_uploads_image_generates_variants_and_blocks_unsafe_files(): void
    {
        Storage::fake('public');

        // Safe PNG upload succeeds and generates thumbnail/webp
        $image = UploadedFile::fake()->image('campus-hero.png', 800, 600);
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/media', ['files' => [$image]])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('media', [
            'faculty_id' => $this->faculty->id,
            'file_type' => 'image',
        ]);

        // Unsafe PHP file upload is blocked
        $phpShell = UploadedFile::fake()->create('exploit.php', 10, 'application/x-httpd-php');
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->post('/admin/media', ['files' => [$phpShell]])
            ->assertSessionHasErrors('files');
    }

    public function test_activity_logs_redact_secrets_and_are_immutable(): void
    {
        $logger = app(ActivityLogger::class);
        $log = $logger->log('settings_updated', null, 'Updated SMTP', null, [
            'smtp_host' => 'smtp.msa.edu.eg',
            'smtp_password' => 'TopSecretPassword123',
            'access_token' => 'tok_live_secret',
        ]);

        $this->assertSame('smtp.msa.edu.eg', $log->new_values['smtp_host']);
        $this->assertSame('[REDACTED]', $log->new_values['smtp_password']);
        $this->assertSame('[REDACTED]', $log->new_values['access_token']);

        $this->expectException(LogicException::class);
        $log->delete();
    }

    public function test_analytics_integrations_encrypt_credentials_and_email_test_works(): void
    {
        Mail::fake();

        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->put('/admin/analytics/integrations/ga4', [
                'is_enabled' => 1,
                'consent_required' => 1,
                'public_config' => ['measurement_id' => 'G-MSA123456'],
                'credentials' => ['service_account_json' => '{"private_key":"super-secret-key"}'],
            ])->assertRedirect();

        $setting = AnalyticsSetting::query()->where('faculty_id', $this->faculty->id)->where('provider', 'ga4')->firstOrFail();
        $this->assertTrue($setting->isConfigured());
        $this->assertStringNotContainsString('super-secret-key', (string) $setting->encrypted_credentials);

        // Secrets must never appear in HTML response
        $this->actingAs($this->superAdmin)
            ->withSession(['cms_active_faculty_id' => $this->faculty->id])
            ->get('/admin/analytics')
            ->assertOk()
            ->assertSee('G-MSA123456')
            ->assertDontSee('super-secret-key');

        // SMTP Test email action
        $this->actingAs($this->superAdmin)
            ->post('/admin/settings/email/test', ['test_email' => 'admin@msa.edu.eg'])
            ->assertRedirect();
    }

    public function test_academic_modules_crud_endpoints_are_accessible(): void
    {
        $session = ['cms_active_faculty_id' => $this->faculty->id];

        foreach (['departments', 'programs', 'research', 'facilities', 'accreditations', 'faqs', 'events', 'seo', 'activity-logs', 'settings'] as $module) {
            $this->actingAs($this->superAdmin)
                ->withSession($session)
                ->get('/admin/'.$module)
                ->assertOk();
        }
    }
}
