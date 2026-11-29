<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddendumRequest extends FormRequest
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
            'alasan_koreksi' => ['required', 'string', 'min:5', 'max:255'],
            'catatan_koreksi' => ['required', 'string', 'min:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alasan_koreksi.required' => 'Alasan pembuatan addendum koreksi wajib diisi.',
            'alasan_koreksi.min' => 'Alasan pembuatan addendum minimal 5 karakter.',
            'alasan_koreksi.max' => 'Alasan pembuatan addendum maksimal 255 karakter.',
            'catatan_koreksi.required' => 'Catatan klinis koreksi/tambahan addendum wajib diisi.',
            'catatan_koreksi.min' => 'Catatan koreksi minimal 10 karakter penjelasan detail.',
        ];
    }
}
