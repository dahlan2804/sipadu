<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'user_id',
        'status_from',
        'status_to',
        'catatan',
    ];

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function labelFrom(): string
    {
        return $this->status_from
            ? (Complaint::STATUS_LABELS[$this->status_from] ?? $this->status_from)
            : 'Pengaduan Dibuat';
    }

    public function labelTo(): string
    {
        return Complaint::STATUS_LABELS[$this->status_to] ?? $this->status_to;
    }
}
