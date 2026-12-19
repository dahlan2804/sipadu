<?php

namespace App\Http\Requests;

use App\Support\LokasiKampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGuestComplaintRequest extends FormRequest
{
    /**
     * Siapa pun boleh melapor tanpa akun, termasuk pengguna yang sudah login.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'lokasi' => ['nullable', 'string', 'max:180', Rule::in(LokasiKampus::semua())],
            'tanggal_kejadian' => ['nullable', 'date', 'before_or_equal:today'],
            'deskripsi' => ['required', 'string', 'min:30', 'max:5000'],
            'identitas' => ['required', Rule::in(['terbuka', 'anonim'])],
            'nama_pelapor' => ['nullable', 'required_if:identitas,terbuka', 'string', 'max:120'],
            'nim' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'lampiran' => ['nullable', 'array', 'max:3'],
            'lampiran.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx',
                'max:4096',
            ],
            'setuju' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori pengaduan.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'lokasi.in' => 'Pilih lokasi kejadian dari daftar yang tersedia.',
            'tanggal_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh melebihi hari ini.',
            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 30 karakter agar admin memahami permasalahan.',
            'identitas.required' => 'Pilih jenis identitas pelapor.',
            'nama_pelapor.required_if' => 'Nama wajib diisi bila Anda memilih "Dengan identitas".',
            'email.required' => 'Email wajib diisi agar Anda dapat melacak pengaduan.',
            'email.email' => 'Format email tidak valid.',
            'lampiran.max' => 'Maksimal 3 lampiran untuk satu pengaduan.',
            'lampiran.*.mimes' => 'Lampiran harus berupa gambar (JPG, PNG, WEBP), PDF, DOC, atau DOCX.',
            'lampiran.*.max' => 'Ukuran setiap lampiran maksimal 4 MB.',
            'setuju.accepted' => 'Anda harus menyetujui pernyataan kebenaran data.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'tanggal_kejadian' => 'tanggal kejadian',
            'nama_pelapor' => 'nama pelapor',
            'nim' => 'NIM',
        ];
    }
}
