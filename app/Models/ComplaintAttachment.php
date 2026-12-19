<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComplaintAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    /** URL aman (melalui controller dengan otorisasi), bukan URL publik langsung. */
    public function url(): string
    {
        return route('attachments.show', $this->id);
    }

    /**
     * Mengirim berkas dari disk privat.
     */
    public function response(): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($this->file_path), 404, 'Berkas lampiran tidak ditemukan.');

        return $disk->response($this->file_path, $this->original_name, [
            'Content-Type' => $this->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function ikon(): string
    {
        return match (true) {
            $this->isImage() => 'bi-file-image',
            $this->isPdf() => 'bi-file-earmark-pdf',
            default => 'bi-file-earmark-text',
        };
    }

    public function ukuranManusiawi(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0, ',', '.').' KB';
        }

        return $bytes.' B';
    }
}
