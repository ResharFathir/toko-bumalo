<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.admin-forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        if (User::query()->where('email', $data['email'])->where('role', 'admin')->exists()) {
            Password::sendResetLink($data);
        }

        return back()->with('status', 'Jika email tersebut terdaftar sebagai admin, tautan reset password akan dikirim.');
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('auth.admin-reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! User::query()->where('email', $data['email'])->where('role', 'admin')->exists()) {
            return back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.'])->withInput($request->only('email'));
        }

        $status = Password::reset($data, function (User $user, string $password): void {
            abort_unless($user->role === 'admin', 404);

            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('admin.login')->with('status', 'Password admin berhasil diperbarui. Silakan masuk.');
        }

        return back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.'])->withInput($request->only('email'));
    }
}
