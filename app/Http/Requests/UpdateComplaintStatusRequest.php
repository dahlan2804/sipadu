<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin'], true);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Complaint::STATUSES)],
            'catatan' => ['required_if:status,'.Complaint::STATUS_DITOLAK, 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Pilih status baru untuk pengaduan ini.',
            'status.in' => 'Status pengaduan tidak valid.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi agar mahasiswa memahami keputusan.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
