@extends('auth.layout')

@section('title', 'Buat password admin baru')

@section('auth-content')
    <p class="auth-kicker">Keamanan akun</p>
    <h1 class="auth-title">Buat password baru</h1>
    <p class="auth-copy">Gunakan password minimal 8 karakter dan simpan di tempat yang aman.</p>

    @if ($errors->any())
        <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="auth-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="auth-field">Email admin
            <input class="form-control auth-input h-11" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required>
        </label>
        <label class="auth-field">Password baru
            <input class="form-control auth-input h-11" type="password" name="password" autocomplete="new-password" required>
        </label>
        <label class="auth-field">Ulangi password baru
            <input class="form-control auth-input h-11" type="password" name="password_confirmation" autocomplete="new-password" required>
        </label>
        <button class="btn btn-primary auth-submit" type="submit">Simpan password baru</button>
    </form>
    <p class="auth-bottom"><a class="auth-link" href="{{ route('admin.login') }}">Kembali ke login admin</a></p>
@endsection
