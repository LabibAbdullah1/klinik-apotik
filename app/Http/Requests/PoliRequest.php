<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PoliRequest extends FormRequest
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
        $poliId = $this->route('poli') ? $this->route('poli')->poli_id : $this->input('poli_id');

        return [
            'kode_poli' => ['required', 'string', 'max:10', 'unique:poli,kode_poli,'.$poliId.',poli_id'],
            'nama_poli' => ['required', 'string', 'max:80'],
            'lokasi_ruangan' => ['required', 'string', 'max:50'],
            'status_aktif' => ['required', 'boolean'],
        ];
    }
}
