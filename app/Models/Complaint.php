<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_DITINJAU = 'sedang_ditinjau';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DITINJAU,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DITOLAK,
    ];

    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
        self::STATUS_DITINJAU => 'Sedang Ditinjau',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    public const STATUS_BADGE = [
        self::STATUS_MENUNGGU => 'warning',
        self::STATUS_DITINJAU => 'info',
        self::STATUS_DIPROSES => 'primary',
        self::STATUS_SELESAI => 'success',
        self::STATUS_DITOLAK => 'danger',
    ];

    public const STATUS_ICONS = [
        self::STATUS_MENUNGGU => 'bi-hourglass-split',
        self::STATUS_DITINJAU => 'bi-search',
        self::STATUS_DIPROSES => 'bi-gear-wide-connected',
        self::STATUS_SELESAI => 'bi-check2-circle',
        self::STATUS_DITOLAK => 'bi-x-circle',
    ];

    protected $fillable = [
        'ticket_number',
        'user_id',
        'reporter_name',
        'reporter_nim',
        'reporter_email',
        'category_id',
        'judul',
        'lokasi',
        'tanggal_kejadian',
        'deskripsi',
        'is_anonymous',
        'status',
        'alasan_penolakan',
        'verified_by',
        'verified_at',
        'handled_by',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
            'is_anonymous' => 'boolean',
            'verified_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Relasi                                                              */
    /* ------------------------------------------------------------------ */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ComplaintAttachment::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->oldest();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ComplaintStatusHistory::class)->oldest();
    }

    /** Tanggapan yang boleh dilihat mahasiswa (tanpa catatan internal admin). */
    public function visibleResponses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->where('is_internal', false)->oldest();
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /* ------------------------------------------------------------------ */
    /* Helper                                                              */
    /* ------------------------------------------------------------------ */

    public static function statusLabels(): array
    {
        return self::STATUS_LABELS;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? Str::headline($this->status);
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGE[$this->status] ?? 'secondary';
    }

    public function statusIcon(): string
    {
        return self::STATUS_ICONS[$this->status] ?? 'bi-dot';
    }

    public function isClosed(): bool
    {
        return in_array($this->status, [self::STATUS_SELESAI, self::STATUS_DITOLAK], true);
    }

    public function canBeRated(): bool
    {
        return $this->status === self::STATUS_SELESAI && $this->rating === null;
    }

    /** Apakah pengaduan dikirim tanpa akun (pelapor tamu). */
    public function isGuestReport(): bool
    {
        return $this->user_id === null;
    }

    /** Nama pelapor yang aman ditampilkan sesuai kebijakan anonim. */
    public function pelaporNama(): string
    {
        if ($this->is_anonymous) {
            return 'Pelapor Anonim';
        }

        return $this->user?->mahasiswa?->nama
            ?? $this->user?->name
            ?? $this->reporter_name
            ?? 'Pelapor Tanpa Akun';
    }

    /** Email pelapor, baik dari akun maupun pelaporan tanpa akun. */
    public function pelaporEmail(): ?string
    {
        return $this->user?->email ?? $this->reporter_email;
    }

    /** NIM pelapor bila tersedia (akun mahasiswa atau isian tamu). */
    public function pelaporNim(): ?string
    {
        return $this->user?->mahasiswa?->nim ?? $this->reporter_nim;
    }

    /** Apakah identitas pelapor boleh dibuka untuk pengguna tertentu. */
    public function canRevealIdentityTo(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (! $this->is_anonymous) {
            return true;
        }

        return $this->user_id === $user->id;
    }

    public function durasiPenyelesaianHari(): ?int
    {
        if (! $this->selesai_at) {
            return null;
        }

        return (int) $this->created_at->diffInDays($this->selesai_at);
    }

    public static function generateTicketNumber(): string
    {
        do {
            $ticket = 'PGD-'.Carbon::now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('ticket_number', $ticket)->exists());

        return $ticket;
    }

    /* ------------------------------------------------------------------ */
    /* Scope filter untuk admin                                            */
    /* ------------------------------------------------------------------ */

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $inner) use ($search) {
                    $inner->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('reporter_name', 'like', "%{$search}%")
                        ->orWhere('reporter_email', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhereHas('mahasiswa', fn (Builder $m) => $m->where('nim', 'like', "%{$search}%")));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['category'] ?? null, fn (Builder $q, string $category) => $q->where('category_id', $category))
            ->when($filters['dari'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filters['sampai'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '<=', $date));
    }
}
