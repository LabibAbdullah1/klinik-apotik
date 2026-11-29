<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObatBatchRequest extends FormRequest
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
            'obat_id' => ['required', 'integer', 'exists:obat,obat_id'],
            'nomor_batch' => ['required', 'string', 'max:40'],
            'tanggal_produksi' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_kedaluwarsa' => ['required', 'date', 'after:today'],
            'stok_awal' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'lokasi_rak' => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'obat_id.required' => 'Obat master wajib dipilih.',
            'obat_id.exists' => 'Obat yang dipilih tidak terdaftar di database.',
            'nomor_batch.required' => 'Nomor batch pabrikasi wajib diisi.',
            'tanggal_produksi.required' => 'Tanggal produksi batch obat wajib diisi.',
            'tanggal_produksi.before_or_equal' => 'Tanggal produksi tidak boleh melebihi hari ini.',
            'tanggal_kedaluwarsa.required' => 'Tanggal kedaluwarsa (Expired Date) wajib diisi.',
            'tanggal_kedaluwarsa.after' => 'Tanggal kedaluwarsa harus berada di masa depan (tidak boleh obat kedaluwarsa).',
            'stok_awal.required' => 'Jumlah stok masuk awal wajib diisi minimal 1 unit.',
            'stok_awal.min' => 'Jumlah stok awal minimal 1 unit.',
            'harga_beli.required' => 'Harga beli faktur wajib diisi.',
            'lokasi_rak.required' => 'Lokasi penempatan rak penyimpanan obat wajib diisi.',
        ];
    }
}
