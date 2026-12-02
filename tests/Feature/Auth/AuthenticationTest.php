<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_petani_can_register_and_role_cannot_be_escalated(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@tanicerdas.test',
            'phone' => '081234567890',
            'address' => 'Desa Mekarsari',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('petani.dashboard'));

        $user = User::where('email', 'siti@tanicerdas.test')->firstOrFail();
        $this->assertSame(UserRole::Petani, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_users_are_redirected_to_dashboard_matching_their_role(): void
    {
        $petani = User::factory()->petani()->create();
        $penyuluh = User::factory()->penyuluh()->create();
        $admin = User::factory()->admin()->create();

        $this->post('/login', [
            'email' => $petani->email,
            'password' => 'password',
        ])->assertRedirect(route('petani.dashboard'));
        $this->post('/logout');

        $this->post('/login', [
            'email' => $penyuluh->email,
            'password' => 'password',
        ])->assertRedirect(route('penyuluh.dashboard'));
        $this->post('/logout');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_role_middleware_blocks_cross_role_access(): void
    {
        $petani = User::factory()->petani()->create();
        $penyuluh = User::factory()->penyuluh()->create();

        $this->actingAs($petani)
            ->get(route('petani.dashboard'))
            ->assertOk();

        $this->actingAs($petani)
            ->get(route('penyuluh.dashboard'))
            ->assertForbidden();

        $this->actingAs($petani)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($penyuluh)
            ->get(route('penyuluh.dashboard'))
            ->assertOk();

        $this->actingAs($penyuluh)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactive = User::factory()->petani()->inactive()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => $inactive->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->petani()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->petani()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('home'));
    }

    public function test_registration_normalizes_email_and_trims_profile_fields(): void
    {
        $response = $this->post('/register', [
            'name' => '  Dewi Lestari  ',
            'email' => '  Dewi.Lestari@Example.COM  ',
            'phone' => '   ',
            'address' => '  Desa Harapan  ',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('petani.dashboard'));

        $user = User::where('email', 'dewi.lestari@example.com')->firstOrFail();
        $this->assertSame('Dewi Lestari', $user->name);
        $this->assertNull($user->phone);
        $this->assertSame('Desa Harapan', $user->address);
    }

    public function test_admin_and_penyuluh_cannot_access_other_role_dashboards(): void
    {
        $penyuluh = User::factory()->penyuluh()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($penyuluh)
            ->get(route('petani.dashboard'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('petani.dashboard'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('penyuluh.dashboard'))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_to_login_from_protected_dashboards(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('petani.dashboard'))->assertRedirect(route('login'));
        $this->get(route('penyuluh.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_visiting_guest_pages_are_redirected_to_their_dashboard(): void
    {
        $petani = User::factory()->petani()->create();
        $penyuluh = User::factory()->penyuluh()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($petani)->get('/login')->assertRedirect(route('petani.dashboard'));
        $this->actingAs($petani)->get('/register')->assertRedirect(route('petani.dashboard'));
        $this->actingAs($penyuluh)->get('/login')->assertRedirect(route('penyuluh.dashboard'));
        $this->actingAs($admin)->get('/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_deactivated_mid_session_is_logged_out_by_role_middleware(): void
    {
        $petani = User::factory()->petani()->create();

        $this->actingAs($petani)
            ->get(route('petani.dashboard'))
            ->assertOk();

        $petani->forceFill(['is_active' => false])->save();

        $response = $this->actingAs($petani->fresh())
            ->get(route('petani.dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_login_ignores_intended_url_belonging_to_different_role(): void
    {
        $petani = User::factory()->petani()->create();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $response = $this->post('/login', [
            'email' => $petani->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($petani);
        $response->assertRedirect(route('petani.dashboard'));
    }
}
