<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResepRequest extends FormRequest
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
            'rekam_medis_id' => ['required', 'integer', 'exists:rekam_medis,rekam_medis_id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obat,obat_id'],
            'items.*.jumlah_diminta' => ['required', 'integer', 'min:1'],
            'items.*.aturan_pakai' => ['required', 'string', 'max:100'],
            'items.*.catatan_racikan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rekam_medis_id.required' => 'Rekam medis terkait wajib disertakan.',
            'rekam_medis_id.exists' => 'Data rekam medis tidak valid.',
            'items.required' => 'Daftar resep obat wajib diisi minimal 1 item.',
            'items.min' => 'Resep wajib memiliki minimal 1 item obat.',
            'items.*.obat_id.required' => 'Obat wajib dipilih.',
            'items.*.obat_id.exists' => 'Obat tidak terdaftar di apotek.',
            'items.*.jumlah_diminta.required' => 'Jumlah obat yang diresepkan wajib diisi.',
            'items.*.jumlah_diminta.min' => 'Jumlah obat minimal 1 unit.',
            'items.*.aturan_pakai.required' => 'Signa / aturan pakai obat wajib diisi (contoh: 3x1 tablet sesudah makan).',
        ];
    }
}
