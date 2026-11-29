<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasienRequest extends FormRequest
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
        $pasienId = $this->route('pasien') ? $this->route('pasien')->pasien_id : $this->input('pasien_id');

        return [
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/', 'unique:pasien,nik,'.$pasienId.',pasien_id'],
            'nama_pasien' => ['required', 'string', 'max:120'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'golongan_darah' => ['required', 'in:A,B,AB,O,Tidak Diketahui'],
            'alamat' => ['required', 'string'],
            'kelurahan' => ['required', 'string', 'max:60'],
            'kecamatan' => ['required', 'string', 'max:60'],
            'kota' => ['required', 'string', 'max:60'],
            'no_hp' => ['required', 'string', 'max:20'],
            'riwayat_alergi' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.size' => 'NIK harus tepat berjumlah 16 digit angka sesuai KTP.',
            'nik.regex' => 'NIK hanya boleh memuat karakter angka 0-9.',
            'nik.unique' => 'NIK ini telah terdaftar pada data pasien lain.',
        ];
    }
}
