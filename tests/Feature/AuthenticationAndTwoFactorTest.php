<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Faculty;
use App\Models\FacultyUser;
use App\Models\Role;
use App\Models\User;
use App\Services\TotpService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_active_user_can_login_and_logout_with_audit_trail(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret@123'),
            'is_active' => true,
            'is_super_admin' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret@123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'login',
        ]);

        $this->get('/admin')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->assertTrue(ActivityLog::query()->where('user_id', $user->id)->where('action', 'logout')->exists());
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret@123'),
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret@123',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_with_two_factor_enabled_must_complete_totp_challenge(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $faculty = Faculty::factory()->create();
        $role = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();

        $user = User::factory()->create([
            'password' => Hash::make('Secret@123'),
            'is_active' => true,
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => ['AAAAAA-BBBBBB'],
            'two_factor_confirmed_at' => now(),
        ]);

        FacultyUser::query()->create([
            'faculty_id' => $faculty->id,
            'user_id' => $user->id,
            'role_id' => $role->id,
            'is_primary' => true,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret@123',
        ])->assertRedirect('/two-factor-challenge');

        // Cannot bypass 2FA to reach /admin
        $this->get('/admin')->assertRedirect('/two-factor-challenge');

        // Invalid code fails
        $this->post('/two-factor-challenge', ['code' => '000000'])
            ->assertSessionHasErrors('code');

        // Valid TOTP succeeds
        $validCode = $totp->codeForSlice($secret, (int) floor(time() / 30));
        $this->post('/two-factor-challenge', ['code' => $validCode])
            ->assertRedirect('/admin');

        $this->get('/admin')->assertOk();
    }
}
