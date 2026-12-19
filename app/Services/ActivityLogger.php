<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    /**
     * Mencatat aktivitas admin ke tabel activity_logs untuk keperluan audit.
     */
    public static function record(string $aksi, ?string $deskripsi = null, ?Model $subject = null, ?User $user = null): ActivityLog
    {
        $user ??= auth()->user();

        return ActivityLog::create([
            'user_id' => $user?->id,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
        ]);
    }
}
