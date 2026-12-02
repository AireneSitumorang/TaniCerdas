<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_tanicerdas_content_for_guests(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TaniCerdas');
        $response->assertSee('Daftar Akun Petani');
        $response->assertSee('Terong Belanda');
        $response->assertDontSee('Laracasts');
        $response->assertDontSee('Deploy now');
    }

    public function test_landing_page_shows_dashboard_cta_for_authenticated_users(): void
    {
        $petani = User::factory()->petani()->create();

        $response = $this->actingAs($petani)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Buka Dashboard');
        $response->assertSee('Keluar');
    }

    public function test_petani_dashboard_renders_user_profile_and_layout(): void
    {
        $petani = User::factory()->petani()->create([
            'name' => 'Pak Slamet',
            'address' => 'Desa Subur',
            'phone' => '08123456789',
        ]);

        $response = $this->actingAs($petani)->get(route('petani.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Petani');
        $response->assertSee('Pak Slamet');
        $response->assertSee('Desa Subur');
        $response->assertSee('08123456789');
        $response->assertSee('Beranda TaniCerdas');
    }

    public function test_penyuluh_dashboard_shows_real_registered_petani_counts(): void
    {
        $penyuluh = User::factory()->penyuluh()->create(['name' => 'Ibu Rina']);
        User::factory()->petani()->count(3)->create(['is_active' => true]);
        User::factory()->petani()->inactive()->create();

        $response = $this->actingAs($penyuluh)->get(route('penyuluh.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Penyuluh Pertanian');
        $response->assertSee('Ibu Rina');
        $response->assertSee('Petani Aktif Terdaftar');
        $response->assertSee('3');
    }

    public function test_admin_dashboard_shows_real_user_statistics_and_table(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        User::factory()->petani()->create(['name' => 'Petani Satu']);
        User::factory()->penyuluh()->create(['name' => 'Penyuluh Satu']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Administrator');
        $response->assertSee('Admin Utama');
        $response->assertSee('Petani Satu');
        $response->assertSee('Penyuluh Satu');
        $response->assertSee('3 / 3 pengguna');
    }

    public function test_cross_role_access_renders_custom_forbidden_page(): void
    {
        $petani = User::factory()->petani()->create();

        $response = $this->actingAs($petani)->get(route('admin.dashboard'));

        $response->assertForbidden();
        $response->assertSee('Akses Tidak Diizinkan');
        $response->assertSee('Ke Dashboard Saya');
    }
}
