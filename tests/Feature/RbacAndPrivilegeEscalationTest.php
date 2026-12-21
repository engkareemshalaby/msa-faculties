<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\FacultyUser;
use App\Models\News;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAndPrivilegeEscalationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_content_editor_cannot_publish_news_directly_or_manage_roles(): void
    {
        $faculty = Faculty::factory()->create();
        $editorRole = Role::query()->where('slug', Role::CONTENT_EDITOR)->firstOrFail();

        $editor = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $faculty->id,
            'user_id' => $editor->id,
            'role_id' => $editorRole->id,
            'is_primary' => true,
        ]);

        // Forbidden from roles and settings management
        $this->actingAs($editor)->get('/admin/roles')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();

        // Attempting to publish news is forced to pending_review server-side
        $this->actingAs($editor)->post('/admin/news', [
            'title_en' => 'Editor Draft Story',
            'title_ar' => 'خبر مسودة',
            'content_en' => '<p>Body text</p>',
            'status' => 'published',
        ])->assertRedirect();

        $news = News::query()->where('title_en', 'Editor Draft Story')->firstOrFail();
        $this->assertSame('pending_review', $news->status);
    }

    public function test_faculty_admin_cannot_escalate_privileges_to_super_admin_or_global_roles(): void
    {
        $faculty = Faculty::factory()->create();
        $facultyAdminRole = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();
        $superAdminRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();

        $facultyAdmin = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $faculty->id,
            'user_id' => $facultyAdmin->id,
            'role_id' => $facultyAdminRole->id,
            'is_primary' => true,
        ]);

        $this->actingAs($facultyAdmin)->post('/admin/users', [
            'name' => 'Attempted Escalation',
            'email' => 'escalate@msa.edu.eg',
            'password' => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
            'locale' => 'en',
            'global_roles' => [$superAdminRole->id],
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'escalate@msa.edu.eg']);
    }

    public function test_protected_system_role_cannot_be_deleted(): void
    {
        $superAdmin = User::factory()->create(['is_active' => true, 'is_super_admin' => true]);
        $superRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($superAdmin)
            ->delete('/admin/roles/'.$superRole->id)
            ->assertRedirect();

        $this->assertDatabaseHas('roles', ['id' => $superRole->id]);
    }
}
