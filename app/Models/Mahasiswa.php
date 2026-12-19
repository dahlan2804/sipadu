<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mahasiswa extends Model
{
    use HasFactory;

    public const PROGRAM_STUDI = [
        'Teknik Informatika',
        'Sistem Informasi',
        'Manajemen Informatika',
        'Komputerisasi Akuntansi',
    ];

    protected $table = 'mahasiswa';

    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'program_studi',
        'jenjang',
        'angkatan',
        'no_hp',
        'alamat',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inisial(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->nama)) ?: [];

        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'MH';
    }

    public function namaAkademik(): string
    {
        return "{$this->jenjang} {$this->program_studi}";
    }
}
