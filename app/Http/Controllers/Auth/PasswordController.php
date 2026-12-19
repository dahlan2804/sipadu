<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.ubah-password');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update(['password' => $request->validated('password')]);

        $request->session()->regenerate();

        ActivityLogger::record('Ubah password', "{$user->roleLabel()} {$user->name} mengganti password akun.");

        return redirect()
            ->route('password.edit')
            ->with('success', 'Password berhasil diperbarui. Gunakan password baru pada login berikutnya.');
    }
}
