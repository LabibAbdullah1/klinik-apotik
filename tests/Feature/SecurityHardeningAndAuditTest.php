<?php

namespace Tests\Feature;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityHardeningAndAuditTest extends TestCase
{
    protected User $adminUser;

    protected User $loketUser;

    protected User $dokterUser;

    protected User $apotekerUser;

    protected User $manajemenUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::where('peran', 'admin')->firstOrFail();
        $this->loketUser = User::where('peran', 'loket')->firstOrFail();
        $this->dokterUser = User::where('peran', 'dokter')->firstOrFail();
        $this->apotekerUser = User::where('peran', 'apoteker')->firstOrFail();
        $this->manajemenUser = User::where('peran', 'manajemen')->firstOrFail();

        RateLimiter::clear('login');
    }

    /**
     * Memverifikasi bahwa setiap respons HTTP menyertakan Security Headers standar OWASP.
     */
    public function test_all_web_responses_contain_owasp_security_headers(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    /**
     * Memverifikasi perlindungan Throttling / Rate Limiting pada formulir login
     * untuk mencegah serangan brute force kata sandi (Maksimal 5 percobaan per menit).
     */
    public function test_login_rate_limiting_throttles_after_max_attempts(): void
    {
        $payload = [
            'email' => 'admin@klinikpekanbaru.id',
            'password' => 'wrong-password-bruteforce',
        ];

        // 5 percobaan pertama ditolak dengan error validasi normal (302 redirect back)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/login', $payload);
            $response->assertSessionHasErrors('password');
        }

        // Percobaan ke-6 wajib diblokir oleh Laravel RateLimiter dengan status 429 Too Many Requests
        $throttleResponse = $this->post('/login', $payload);
        $throttleResponse->assertStatus(429);
    }

    /**
     * Memverifikasi perlindungan XSS (Cross-Site Scripting) pada output Blade
     * bahwa tag script berbahaya lolos sanitasi / htmlspecialchars dan tidak dieksekusi mentah.
     */
    public function test_xss_payload_in_patient_data_is_escaped_in_blade(): void
    {
        $xssPayload = "<script>alert('XSS-ATTACK-TEST')</script>";

        // Uji data pasien dengan nama mengandung payload script
        $pasien = Pasien::create([
            'no_rm' => 'RM-XSS-'.rand(1000, 9999),
            'nama_pasien' => 'Pasien XSS '.$xssPayload,
            'nik' => '147101010199'.rand(1000, 9999),
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1995-05-15',
            'alamat' => 'Alamat Uji Sanitasi XSS',
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($this->loketUser)->get(route('pasien.index', ['search' => 'XSS-ATTACK-TEST']));

        $response->assertStatus(200);

        // Pastikan tag script tidak dirender mentah tanpa encoding
        $response->assertDontSee($xssPayload, false);

        // Pastikan yang muncul adalah entitas HTML yang ter-escape secara aman
        $response->assertSee(e($xssPayload), false);

        // Bersihkan data uji
        $pasien->delete();
    }

    /**
     * Memverifikasi isolasi hak akses (RBAC & IDOR Prevention) antar 5 peran:
     * - Loket dilarang mengakses modul dokter, apotek, dan analitik eksekutif.
     * - Dokter dilarang mengakses modul master loket, apotek, dan analitik eksekutif.
     * - Apoteker dilarang mengakses modul loket, bilik periksa dokter, dan analitik eksekutif.
     */
    public function test_role_based_access_control_and_module_isolation(): void
    {
        // 1. Loket dilarang mengakses bilik dokter (403), resep apotek (403), dan analitik (403)
        $this->actingAs($this->loketUser)->get(route('poli.antrean'))->assertStatus(403);
        $this->actingAs($this->loketUser)->get(route('apotek.resep.index'))->assertStatus(403);
        $this->actingAs($this->loketUser)->get(route('laporan.dashboard'))->assertStatus(403);

        // 2. Dokter dilarang mengakses pendaftaran loket (403), stok batch apotek (403), dan analitik (403)
        $this->actingAs($this->dokterUser)->get(route('pendaftaran.index'))->assertStatus(403);
        $this->actingAs($this->dokterUser)->get(route('apotek.batch.index'))->assertStatus(403);
        $this->actingAs($this->dokterUser)->get(route('laporan.dashboard'))->assertStatus(403);

        // 3. Apoteker dilarang mengakses master poli (403), antrean poli dokter (403), dan analitik (403)
        $this->actingAs($this->apotekerUser)->get(route('admin.poli.index'))->assertStatus(403);
        $this->actingAs($this->apotekerUser)->get(route('poli.antrean'))->assertStatus(403);
        $this->actingAs($this->apotekerUser)->get(route('laporan.dashboard'))->assertStatus(403);

        // 4. Pengguna belum login (Guest) dilarang mengakses seluruh modul terlindungi dan diarahkan ke login
        auth()->logout();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('loket.dashboard'))->assertRedirect(route('login'));
        $this->get(route('dokter.dashboard'))->assertRedirect(route('login'));
        $this->get(route('apotek.dashboard'))->assertRedirect(route('login'));
        $this->get(route('laporan.dashboard'))->assertRedirect(route('login'));
    }
}
