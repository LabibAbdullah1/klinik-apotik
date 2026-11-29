<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Dapatkan aturan validasi yang berlaku untuk permintaan ini.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->user_id;

        return [
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($userId, 'user_id'),
            ],
            'password' => [
                $userId ? 'nullable' : 'required',
                'string',
                'min:6',
                'max:255',
            ],
            'peran' => [
                'required',
                'string',
                Rule::in(['admin', 'loket', 'dokter', 'apoteker', 'manajemen']),
            ],
            'is_aktif' => ['required', 'boolean'],
        ];
    }

    /**
     * Pesan kesalahan khusus untuk validasi input pengguna.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap pengguna wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar oleh pengguna lain.',
            'password.required' => 'Kata sandi wajib diisi untuk pengguna baru.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'peran.required' => 'Peran pengguna wajib dipilih.',
            'peran.in' => 'Peran yang dipilih tidak valid.',
            'is_aktif.required' => 'Status keaktifan akun wajib ditentukan.',
        ];
    }
}
