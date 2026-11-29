<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRekamMedisRequest extends FormRequest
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
            'pendaftaran_id' => ['required', 'integer', 'exists:pendaftaran,pendaftaran_id'],
            'tekanan_darah' => ['required', 'string', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'suhu_tubuh' => ['required', 'numeric', 'between:30.0,45.0'],
            'nadi' => ['required', 'integer', 'between:30,250'],
            'berat_badan' => ['required', 'numeric', 'between:1.0,300.0'],
            'tinggi_badan' => ['required', 'numeric', 'between:30.0,250.0'],
            'anamnesis' => ['required', 'string', 'min:5'],
            'pemeriksaan_fisik' => ['required', 'string', 'min:5'],
            'tindakan_medis' => ['nullable', 'string'],
            'catatan_edukasi' => ['nullable', 'string'],
            'diagnosa_utama_id' => ['required', 'integer', 'exists:master_icd10,icd_id'],
            'diagnosa_utama_keterangan' => ['nullable', 'string', 'max:255'],
            'diagnosa_sekunder' => ['nullable', 'array'],
            'diagnosa_sekunder.*.icd_id' => [
                'required_with:diagnosa_sekunder',
                'integer',
                'exists:master_icd10,icd_id',
                'different:diagnosa_utama_id',
            ],
            'diagnosa_sekunder.*.keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pendaftaran_id.required' => 'Nomor antrean / pendaftaran wajib disertakan.',
            'pendaftaran_id.exists' => 'Data pendaftaran tidak valid.',
            'tekanan_darah.required' => 'Tekanan darah wajib diukur dan diisi.',
            'tekanan_darah.regex' => 'Format tekanan darah harus berupa sistol/diastol (contoh: 120/80).',
            'suhu_tubuh.required' => 'Suhu tubuh wajib diisi.',
            'suhu_tubuh.between' => 'Suhu tubuh harus berada di rentang fisiologis 30.0 - 45.0 °C.',
            'nadi.required' => 'Frekuensi denyut nadi wajib diisi.',
            'nadi.between' => 'Frekuensi nadi harus berada di rentang 30 - 250 bpm.',
            'berat_badan.required' => 'Berat badan pasien wajib diisi.',
            'berat_badan.between' => 'Berat badan harus berada di rentang 1.0 - 300.0 kg.',
            'tinggi_badan.required' => 'Tinggi badan pasien wajib diisi.',
            'tinggi_badan.between' => 'Tinggi badan harus berada di rentang 30.0 - 250.0 cm.',
            'anamnesis.required' => 'Anamnesis / riwayat keluhan pasien wajib diisi secara lengkap.',
            'anamnesis.min' => 'Anamnesis minimal 5 karakter deskripsi klinis.',
            'pemeriksaan_fisik.required' => 'Pemeriksaan fisik objektif wajib diisi.',
            'pemeriksaan_fisik.min' => 'Pemeriksaan fisik minimal 5 karakter.',
            'diagnosa_utama_id.required' => 'Diagnosa utama ICD-10 wajib dipilih tepat satu kode.',
            'diagnosa_utama_id.exists' => 'Kode ICD-10 untuk diagnosa utama tidak ditemukan.',
            'diagnosa_sekunder.*.icd_id.exists' => 'Kode ICD-10 diagnosa sekunder tidak valid.',
            'diagnosa_sekunder.*.icd_id.different' => 'Diagnosa sekunder tidak boleh menduplikasi kode diagnosa utama.',
        ];
    }
}
