@extends('auth.layout')

@section('title', 'Daftar pelanggan')

@section('auth-content')
    <p class="auth-kicker">Buat akun</p>
    <h1 class="auth-title">Gabung dengan Bumalo</h1>
    <p class="auth-copy">Daftar untuk mulai menjelajahi koleksi sepatu olahraga.</p>

    @if ($errors->any())
        <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="auth-form">
        @csrf
        <label class="auth-field">Nama lengkap
            <input class="form-control auth-input h-11" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
        </label>
        <label class="auth-field">Email
            <input class="form-control auth-input h-11" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </label>
        <label class="auth-field">Kata sandi
            <span class="password-field"><input id="register-password" class="form-control auth-input h-11" type="password" name="password" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle="register-password" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button></span>
        </label>
        <label class="auth-field">Ulangi kata sandi
            <span class="password-field"><input id="register-password-confirmation" class="form-control auth-input h-11" type="password" name="password_confirmation" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle="register-password-confirmation" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button></span>
        </label>
        <button class="btn btn-primary auth-submit" type="submit">Buat akun</button>
    </form>
    <p class="auth-bottom">Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk</a></p>
@endsection
