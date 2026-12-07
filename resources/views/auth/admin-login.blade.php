@extends('auth.layout')

@section('title', 'Masuk admin')

@section('auth-content')
    <p class="auth-kicker">Area administrator</p>
    <h1 class="auth-title">Masuk ke dashboard</h1>
    <p class="auth-copy">Kelola katalog dan stok produk Bumalo.</p>

    @if (session('status'))
        <div class="auth-status" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->has('email') || $errors->has('password'))
        <div class="auth-alert" role="alert">
            @if ($errors->has('email')) {{ $errors->first('email') }} @else {{ $errors->first('password') }} @endif
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}" class="auth-form">
        @csrf
        <label class="auth-field">Email admin
            <input class="form-control auth-input h-11" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </label>
        <label class="auth-field">Kata sandi
            <span class="password-field"><input id="admin-password" class="form-control auth-input h-11" type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="admin-password" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button></span>
        </label>
        <a class="auth-link auth-forgot-link" href="{{ route('password.request') }}">Lupa password?</a>
        <button class="btn btn-primary auth-submit" type="submit">Masuk sebagai admin</button>
    </form>
    <p class="auth-bottom"><a class="auth-link" href="{{ route('login') }}">Kembali ke login pelanggan</a></p>
@endsection
