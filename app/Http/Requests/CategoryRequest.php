<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'urutan' => $this->input('urutan', 0),
            'ikon' => $this->input('ikon') ?: 'bi-tag',
        ]);
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'nama' => [
                'required', 'string', 'max:120',
                Rule::unique('categories', 'nama')->ignore($category?->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'ikon' => ['required', 'string', 'max:60'],
            'urutan' => ['required', 'integer', 'min:0', 'max:99'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
            'ikon.required' => 'Pilih ikon untuk kategori ini.',
            'urutan.integer' => 'Urutan harus berupa angka.',
        ];
    }
}
