<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'pasien_id' => ['required', 'integer', 'exists:pasien,pasien_id'],
            'jadwal_id' => ['required', 'integer', 'exists:jadwal_praktik,jadwal_id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'keluhan_awal' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pasien_id.required' => 'Pasien wajib dipilih.',
            'pasien_id.exists' => 'Data pasien tidak valid.',
            'jadwal_id.required' => 'Jadwal dokter / poli wajib dipilih.',
            'jadwal_id.exists' => 'Jadwal praktik tidak ditemukan.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'keluhan_awal.required' => 'Keluhan awal pasien wajib diisi untuk rujukan dokter.',
        ];
    }
}
