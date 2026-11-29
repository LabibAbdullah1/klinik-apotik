<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\User;
use App\Services\PatientService;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    protected User $adminUser;

    protected User $loketUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('peran', 'admin')->first();
        $this->loketUser = User::where('peran', 'loket')->first();
    }

    public function test_patient_auto_rm_number_generation_format(): void
    {
        $service = app(PatientService::class);
        $noRm = $service->generateNomorRm();

        $year = date('Y');
        $this->assertMatchesRegularExpression("/^RM-{$year}-\\d{5}$/", $noRm);
    }

    public function test_patient_registration_with_valid_16_digit_nik(): void
    {
        $uniqueNik = '147101'.rand(1000000000, 9999999999);

        $response = $this->actingAs($this->loketUser)->post(route('pasien.store'), [
            'nik' => $uniqueNik,
            'nama_pasien' => 'Pasien Uji Unit',
            'tanggal_lahir' => '1995-05-15',
            'jenis_kelamin' => 'L',
            'golongan_darah' => 'B',
            'alamat' => 'Jl. Panam Raya No. 10',
            'kelurahan' => 'Tuah Karya',
            'kecamatan' => 'Tuah Madani',
            'kota' => 'Pekanbaru',
            'no_hp' => '081270001122',
            'riwayat_alergi' => 'Tidak ada',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pasien', [
            'nik' => $uniqueNik,
            'nama_pasien' => 'Pasien Uji Unit',
        ]);
    }

    public function test_patient_registration_rejects_invalid_nik_length(): void
    {
        $response = $this->actingAs($this->loketUser)->post(route('pasien.store'), [
            'nik' => '1471011234', // Only 10 digits
            'nama_pasien' => 'Pasien NIK Gagal',
            'tanggal_lahir' => '1995-05-15',
            'jenis_kelamin' => 'L',
            'golongan_darah' => 'O',
            'alamat' => 'Jl. Sukajadi',
            'kelurahan' => 'Sukajadi',
            'kecamatan' => 'Sukajadi',
            'kota' => 'Pekanbaru',
            'no_hp' => '081233445566',
        ]);

        $response->assertSessionHasErrors('nik');
    }

    public function test_patient_registration_rejects_duplicate_nik(): void
    {
        $existing = Pasien::first();
        $this->assertNotNull($existing);

        $response = $this->actingAs($this->loketUser)->post(route('pasien.store'), [
            'nik' => $existing->nik,
            'nama_pasien' => 'Pasien Duplikat',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'P',
            'golongan_darah' => 'A',
            'alamat' => 'Jl. Riau',
            'kelurahan' => 'Air Hitam',
            'kecamatan' => 'Payung Sekaki',
            'kota' => 'Pekanbaru',
            'no_hp' => '081399887766',
        ]);

        $response->assertSessionHasErrors('nik');
    }

    public function test_admin_can_create_new_poli(): void
    {
        $kodePoli = 'POL-'.rand(1000, 9999);

        $response = $this->actingAs($this->adminUser)->post(route('admin.poli.store'), [
            'kode_poli' => $kodePoli,
            'nama_poli' => 'Poli Test Otomatis',
            'lokasi_ruangan' => 'Lantai 2 Ruang 208',
            'status_aktif' => 1,
        ]);

        $response->assertRedirect(route('admin.poli.index'));
        $this->assertDatabaseHas('poli', [
            'kode_poli' => $kodePoli,
        ]);
    }

    public function test_loket_cannot_manage_master_poli(): void
    {
        $response = $this->actingAs($this->loketUser)->get(route('admin.poli.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_new_dokter(): void
    {
        $noSip = 'SIP-PKU/'.rand(1000, 9999);
        $noStr = 'STR-PKU/'.rand(1000, 9999);

        $response = $this->actingAs($this->adminUser)->post(route('admin.dokter.store'), [
            'nama_dokter' => 'dr. Dokter Uji Baru, Sp.A',
            'no_sip' => $noSip,
            'no_str' => $noStr,
            'spesialisasi' => 'Spesialis Anak',
            'no_telepon' => '081377889900',
            'status_aktif' => 1,
        ]);

        $response->assertRedirect(route('admin.dokter.index'));
        $this->assertDatabaseHas('dokter', [
            'no_sip' => $noSip,
        ]);
    }

    public function test_jadwal_praktik_rejects_invalid_time_range(): void
    {
        $poli = Poli::first();
        $dokter = Dokter::first();

        $response = $this->actingAs($this->adminUser)->post(route('admin.jadwal.store'), [
            'poli_id' => $poli->poli_id,
            'dokter_id' => $dokter->dokter_id,
            'hari_praktik' => 'Rabu',
            'jam_mulai' => '14:00',
            'jam_selesai' => '08:00', // Selesai before mulai
            'kuota_harian' => 20,
            'status_jadwal' => 'Aktif',
        ]);

        $response->assertSessionHasErrors('jam_selesai');
    }
}
