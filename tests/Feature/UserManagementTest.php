<?php

namespace Tests\Feature;

use App\Models\AuditLogAktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    protected User $adminUser;

    protected User $loketUser;

    protected User $dokterUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::where('peran', 'admin')->firstOrFail();
        $this->loketUser = User::where('peran', 'loket')->firstOrFail();
        $this->dokterUser = User::where('peran', 'dokter')->firstOrFail();
    }

    /**
     * Memverifikasi administrator dapat melihat daftar akun pengguna dan statistik.
     */
    public function test_admin_can_access_user_index_and_see_user_list(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.user.index'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Pengguna Staf');
        $response->assertSee('Kelola Akun Staf');
        $response->assertSee($this->adminUser->nama_lengkap);
        $response->assertSee($this->loketUser->email);
    }

    /**
     * Memverifikasi peran non-admin (Loket, Dokter) dilarang mengakses kelola akun (403 Forbidden).
     */
    public function test_non_admin_cannot_access_user_management(): void
    {
        $loketResponse = $this->actingAs($this->loketUser)->get(route('admin.user.index'));
        $loketResponse->assertStatus(403);

        $dokterResponse = $this->actingAs($this->dokterUser)->get(route('admin.user.index'));
        $dokterResponse->assertStatus(403);
    }

    /**
     * Memverifikasi administrator dapat membuat akun pengguna baru.
     */
    public function test_admin_can_create_new_user(): void
    {
        $uniqueNum = rand(1000, 9999);
        $payload = [
            'nama_lengkap' => 'Ns. Ratna Dewi '.$uniqueNum,
            'email' => 'ratna.dewi.'.$uniqueNum.'@klinikpekanbaru.id',
            'password' => 'password123',
            'peran' => 'loket',
            'is_aktif' => 1,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.user.store'), $payload);

        $response->assertRedirect(route('admin.user.index'));
        $response->assertSessionHas('success');

        $created = User::where('email', $payload['email'])->first();
        $this->assertNotNull($created);
        $this->assertEquals('Ns. Ratna Dewi '.$uniqueNum, $created->nama_lengkap);
        $this->assertEquals('loket', $created->peran);
        $this->assertTrue($created->is_aktif);
        $this->assertTrue(Hash::check('password123', $created->password));

        // Verifikasi audit log
        $audit = AuditLogAktivitas::where('nama_tabel', 'users')
            ->where('aksi', 'INSERT')
            ->where('record_id', (string) $created->user_id)
            ->first();
        $this->assertNotNull($audit);
    }

    /**
     * Memverifikasi administrator dapat memperbarui data pengguna.
     */
    public function test_admin_can_update_existing_user(): void
    {
        $testUser = User::where('peran', 'loket')->firstOrFail();

        $payload = [
            'nama_lengkap' => 'Nama Baru Staf Loket',
            'email' => $testUser->email,
            'peran' => 'loket',
            'is_aktif' => 1,
        ];

        $response = $this->actingAs($this->adminUser)->put(route('admin.user.update', $testUser), $payload);

        $response->assertRedirect(route('admin.user.index'));
        $response->assertSessionHas('success');

        $testUser->refresh();
        $this->assertEquals('Nama Baru Staf Loket', $testUser->nama_lengkap);
    }

    /**
     * Memverifikasi perlindungan keamanan: Administrator tidak dapat menonaktifkan
     * atau mendemosi akunnya sendiri yang sedang aktif digunakan.
     */
    public function test_admin_cannot_deactivate_or_demote_their_own_account(): void
    {
        // 1. Upaya menonaktifkan akun sendiri melalui formulir edit
        $payload = [
            'nama_lengkap' => $this->adminUser->nama_lengkap,
            'email' => $this->adminUser->email,
            'peran' => 'admin',
            'is_aktif' => 0,
        ];

        $response = $this->actingAs($this->adminUser)->put(route('admin.user.update', $this->adminUser), $payload);
        $response->assertSessionHas('error');
        $this->adminUser->refresh();
        $this->assertTrue($this->adminUser->is_aktif);

        // 2. Upaya menonaktifkan akun sendiri melalui endpoint toggleStatus
        $toggleResponse = $this->actingAs($this->adminUser)->post(route('admin.user.toggle-status', $this->adminUser));
        $toggleResponse->assertSessionHas('error');
        $this->adminUser->refresh();
        $this->assertTrue($this->adminUser->is_aktif);
    }

    /**
     * Memverifikasi administrator dapat menonaktifkan dan mengaktifkan akun pengguna lain.
     */
    public function test_admin_can_toggle_other_user_status(): void
    {
        $targetUser = User::where('user_id', '!=', $this->adminUser->user_id)->firstOrFail();
        $initialStatus = $targetUser->is_aktif;

        // Toggle pertama: status berbalik
        $response = $this->actingAs($this->adminUser)->post(route('admin.user.toggle-status', $targetUser));
        $response->assertSessionHas('success');

        $targetUser->refresh();
        $this->assertEquals(! $initialStatus, $targetUser->is_aktif);

        // Toggle kedua: status kembali semula
        $response2 = $this->actingAs($this->adminUser)->post(route('admin.user.toggle-status', $targetUser));
        $response2->assertSessionHas('success');

        $targetUser->refresh();
        $this->assertEquals($initialStatus, $targetUser->is_aktif);
    }
}
