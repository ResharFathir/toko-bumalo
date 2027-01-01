@extends('auth.layout')

@section('title', 'Masuk pelanggan')

@section('auth-content')
    <p class="auth-kicker">Akun pelanggan</p>
    <h1 class="auth-title">Selamat datang kembali</h1>
    <p class="auth-copy">Masuk untuk melihat koleksi sepatu pilihan Bumalo.</p>

    @if(session('status'))<p class="auth-status">{{ session('status') }}</p>@endif
    @if ($errors->any())
        <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="auth-form">
        @csrf
        <label class="auth-field">Email
            <input class="form-control auth-input h-11" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </label>
        <label class="auth-field">Kata sandi
            <span class="password-field"><input id="customer-password" class="form-control auth-input h-11" type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="customer-password" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button></span>
        </label>
        <label class="auth-remember"><input class="form-check-input" type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="btn btn-primary auth-submit" type="submit">Masuk</button>
    </form>
    <p class="auth-bottom"><a class="auth-link" href="{{ route('recovery') }}">Lupa kata sandi?</a><br>Belum punya akun? <a class="auth-link" href="{{ route('register') }}">Daftar pelanggan</a><br><a class="auth-link" href="{{ route('admin.login') }}">Masuk sebagai admin</a></p>
@endsection
