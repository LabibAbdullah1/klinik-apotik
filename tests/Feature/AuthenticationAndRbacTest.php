<?php

namespace Tests\Feature;

use App\Models\RekamMedis;
use App\Models\User;
use App\Models\ViewPasienLaporan;
use RuntimeException;
use Tests\TestCase;

class AuthenticationAndRbacTest extends TestCase
{
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Autentikasi Pengguna');
        $response->assertSee('Masuk ke Aplikasi');
        $response->assertSee('Klinik Pratama & Apotek Nasional', false);
    }

    public function test_admin_can_authenticate_and_redirect_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@klinikpekanbaru.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_loket_can_authenticate_and_redirect_to_loket_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'loket1@klinikpekanbaru.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('loket.dashboard'));
    }

    public function test_dokter_can_authenticate_and_redirect_to_dokter_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'dr.amirul@klinikpekanbaru.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dokter.dashboard'));
    }

    public function test_apoteker_can_authenticate_and_redirect_to_apotek_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'apt.melati@klinikpekanbaru.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('apotek.dashboard'));
    }

    public function test_manajemen_can_authenticate_and_redirect_to_laporan_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'manajemen@klinikpekanbaru.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('laporan.dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@klinikpekanbaru.id',
            'password' => 'salah-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('password');
    }

    public function test_inactive_user_cannot_authenticate(): void
    {
        $user = User::where('email', 'loket1@klinikpekanbaru.id')->first();
        $originalStatus = $user->is_aktif;

        try {
            $user->update(['is_aktif' => 0]);

            $response = $this->post('/login', [
                'email' => 'loket1@klinikpekanbaru.id',
                'password' => 'password123',
            ]);

            $this->assertGuest();
            $response->assertSessionHasErrors('email');
        } finally {
            $user->update(['is_aktif' => $originalStatus]);
        }
    }

    public function test_unauthenticated_user_cannot_access_protected_dashboards(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('loket.dashboard'))->assertRedirect(route('login'));
        $this->get(route('dokter.dashboard'))->assertRedirect(route('login'));
        $this->get(route('apotek.dashboard'))->assertRedirect(route('login'));
        $this->get(route('laporan.dashboard'))->assertRedirect(route('login'));
    }

    public function test_rbac_prevents_loket_from_accessing_dokter_dashboard(): void
    {
        $loketUser = User::where('peran', 'loket')->first();

        $response = $this->actingAs($loketUser)->get(route('dokter.dashboard'));

        $response->assertStatus(403);
    }

    public function test_rbac_prevents_dokter_from_accessing_apotek_dashboard(): void
    {
        $dokterUser = User::where('peran', 'dokter')->first();

        $response = $this->actingAs($dokterUser)->get(route('apotek.dashboard'));

        $response->assertStatus(403);
    }

    public function test_user_can_logout_successfully(): void
    {
        $adminUser = User::where('peran', 'admin')->first();

        $response = $this->actingAs($adminUser)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_mysql_laporan_masks_nik_patient_data(): void
    {
        $pasienLaporan = ViewPasienLaporan::first();

        $this->assertNotNull($pasienLaporan);
        $this->assertMatchesRegularExpression('/^\d{4}\*{8}\d{4}$/', $pasienLaporan->nik_tersamar);
        $this->assertStringNotContainsString(' ', $pasienLaporan->nik_tersamar);
    }

    public function test_rekam_medis_model_immutability_throws_exception_on_update(): void
    {
        $rm = RekamMedis::first();

        $this->assertNotNull($rm);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('PMK 24/2022');

        $rm->update([
            'anamnesis' => 'Mencoba memodifikasi rekam medis historis',
        ]);
    }
}
