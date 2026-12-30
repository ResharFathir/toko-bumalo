<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function customerLoginForm(): View|RedirectResponse
    {
        return Auth::check() ? redirect()->route('home') : view('auth.login');
    }

    public function registerForm(): View|RedirectResponse
    {
        return Auth::check() ? redirect()->route('home') : view('auth.register');
    }

    public function adminLoginForm(): View|RedirectResponse
    {
        return Auth::check() && Auth::user()?->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : view('auth.admin-login');
    }

    public function customerLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);
        $user = User::where('email', $credentials['email'])->where('role', 'customer')->first();

        if ($user?->blocked) {
            return back()->withErrors(['email' => 'Akun dinonaktifkan. Hubungi admin.']);
        }
        if (! $user) {
            return back()->withErrors(['email' => 'Email pelanggan tidak ditemukan.'])->onlyInput('email');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password yang dimasukkan salah.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);
        $user = User::where('email', $credentials['email'])->where('role', 'admin')->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Email admin tidak ditemukan.'])->onlyInput('email');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password yang dimasukkan salah.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($validated + ['role' => 'customer']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
