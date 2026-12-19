<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'pesan' => ['required', 'string', 'min:5', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'pesan.required' => 'Isi tanggapan tidak boleh kosong.',
            'pesan.min' => 'Tanggapan minimal 5 karakter.',
            'pesan.max' => 'Tanggapan maksimal 2000 karakter.',
        ];
    }
}
