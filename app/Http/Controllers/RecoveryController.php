<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class RecoveryController extends Controller
{
    public function email(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email|max:255']);
        Password::sendResetLink($data + ['role' => 'customer', 'blocked' => false]);

        return back()->with('status', 'Jika email terdaftar dan akun aktif, tautan pemulihan akan dikirim. Periksa juga folder spam.');
    }

    public function issue(User $user): RedirectResponse
    {
        abort_unless($user->role === 'customer' && ! $user->blocked, 403);
        $token = Password::createToken($user);
        Store::log('Membuat kode pemulihan untuk '.$user->name);

        return back()->with('recovery_code', $token)->with('status', 'Berikan kode sekali pakai ini hanya kepada pemilik akun '.$user->email.' setelah memeriksa identitasnya.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => 'required|email', 'token' => 'required|string|max:150', 'password' => 'required|string|confirmed|min:8|max:100']);
        $result = Password::reset($credentials + ['role' => 'customer', 'blocked' => false], function (User $user, string $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();
            Store::log('Kata sandi pelanggan dipulihkan.', null, $user->name);
        });
        if ($result !== Password::PASSWORD_RESET) {
            return back()->withErrors(['token' => 'Email atau kode tidak cocok, atau kode sudah kedaluwarsa.']);
        }

        return redirect()->route('login')->with('status', 'Kata sandi diperbarui. Silakan masuk.');
    }
}
