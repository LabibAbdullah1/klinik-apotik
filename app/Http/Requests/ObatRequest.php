<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ObatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $obatId = $this->route('obat') ? $this->route('obat')->obat_id : null;

        return [
            'kode_obat' => [
                'required',
                'string',
                'max:20',
                Rule::unique('obat', 'kode_obat')->ignore($obatId, 'obat_id'),
            ],
            'nama_obat' => ['required', 'string', 'max:150'],
            'zat_aktif' => ['required', 'string', 'max:150'],
            'golongan_obat' => ['required', Rule::in(['Bebas', 'Bebas Terbatas', 'Keras', 'Psikotropika', 'Narkotika'])],
            'bentuk_sediaan' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.unique' => 'Kode obat sudah terdaftar di sistem inventori.',
            'nama_obat.required' => 'Nama dagang/paten obat wajib diisi.',
            'zat_aktif.required' => 'Komposisi zat aktif wajib diisi.',
            'golongan_obat.required' => 'Golongan obat wajib dipilih sesuai ketentuan Kemenkes.',
            'golongan_obat.in' => 'Golongan obat harus salah satu dari: Bebas, Bebas Terbatas, Keras, Psikotropika, Narkotika.',
            'bentuk_sediaan.required' => 'Bentuk sediaan obat (Tablet, Sirup, Injeksi, Kapsul) wajib diisi.',
            'satuan.required' => 'Satuan kemasan obat (Strip, Botol, Vial, Ampul, Tablet) wajib diisi.',
            'stok_minimum.required' => 'Batas stok minimum wajib diisi.',
            'harga_jual.required' => 'Harga jual obat wajib diisi.',
        ];
    }
}
