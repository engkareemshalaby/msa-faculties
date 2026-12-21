<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationAndBilingualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_user_can_switch_between_arabic_rtl_and_english_ltr(): void
    {
        $user = User::factory()->create(['is_active' => true, 'is_super_admin' => true, 'locale' => 'en']);

        $this->actingAs($user)
            ->get('/locale/ar')
            ->assertRedirect();

        $this->assertSame('ar', $user->fresh()->locale);

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('جامعة MSA');

        // Verify redesigned core modules render cleanly in Arabic RTL
        foreach (['/admin/pages', '/admin/news', '/admin/events', '/admin/menus', '/admin/media?view=list', '/admin/roles', '/admin/settings'] as $uri) {
            $this->actingAs($user)->get($uri)->assertOk()->assertSee('dir="rtl"', false);
        }

        $this->actingAs($user)
            ->get('/locale/en')
            ->assertRedirect();

        $this->assertSame('en', $user->fresh()->locale);

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('MSA University');
    }
}
