<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokterRequest extends FormRequest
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
        $dokterId = $this->route('dokter') ? $this->route('dokter')->dokter_id : $this->input('dokter_id');

        return [
            'nama_dokter' => ['required', 'string', 'max:120'],
            'no_str' => ['required', 'string', 'max:40', 'unique:dokter,no_str,'.$dokterId.',dokter_id'],
            'no_sip' => ['required', 'string', 'max:40', 'unique:dokter,no_sip,'.$dokterId.',dokter_id'],
            'spesialisasi' => ['required', 'string', 'max:80'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'user_id' => ['nullable', 'integer', 'exists:users,user_id'],
            'status_aktif' => ['required', 'boolean'],
        ];
    }
}
