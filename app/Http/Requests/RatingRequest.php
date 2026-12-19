<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RatingRequest extends FormRequest
{
    /**
     * Penilaian hanya boleh dikirim untuk tiket yang sudah diverifikasi
     * (nomor tiket + email) pada sesi pelacakan ini.
     */
    public function authorize(): bool
    {
        $ticket = strtoupper((string) $this->route('ticket'));
        $tracked = (array) $this->session()->get('tracked_tickets', []);

        return $ticket !== '' && array_key_exists($ticket, $tracked);
    }

    public function rules(): array
    {
        return [
            'nilai' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.required' => 'Pilih nilai kepuasan terlebih dahulu.',
            'nilai.between' => 'Nilai kepuasan harus antara 1 sampai 5.',
            'komentar.max' => 'Komentar maksimal 500 karakter.',
        ];
    }
}
