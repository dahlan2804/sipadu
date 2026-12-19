<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    /**
     * Admin & pimpinan dapat melihat semua pengaduan; pemilik akun
     * (data lama) hanya pengaduan miliknya sendiri.
     */
    public function view(User $user, Complaint $complaint): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_PIMPINAN)
            || $complaint->user_id === $user->id;
    }

    public function update(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }

    /**
     * Identitas pelapor anonim hanya boleh diakses pemilik akun.
     */
    public function revealIdentity(User $user, Complaint $complaint): bool
    {
        return $complaint->canRevealIdentityTo($user);
    }
}
