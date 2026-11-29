<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JadwalPraktikRequest extends FormRequest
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
            'poli_id' => ['required', 'integer', 'exists:poli,poli_id'],
            'dokter_id' => ['required', 'integer', 'exists:dokter,dokter_id'],
            'hari_praktik' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:100'],
            'status_jadwal' => ['required', 'in:Aktif,Libur,Nonaktif'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jam_selesai.after' => 'Jam selesai praktik harus setelah jam mulai.',
            'kuota_harian.between' => 'Kuota harian praktik harus di antara 1 dan 100 pasien.',
        ];
    }
}
