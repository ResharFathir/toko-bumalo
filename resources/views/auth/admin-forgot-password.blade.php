@extends('auth.layout')

@section('title', 'Reset password admin')

@section('auth-content')
    <p class="auth-kicker">Keamanan akun</p>
    <h1 class="auth-title">Reset password admin</h1>
    <p class="auth-copy">Masukkan email admin. Jika terdaftar, kami akan mengirim tautan untuk membuat password baru.</p>

    @if (session('status'))
        <div class="auth-status" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf
        <label class="auth-field">Email admin
            <input class="form-control auth-input h-11" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </label>
        <button class="btn btn-primary auth-submit" type="submit">Kirim tautan reset</button>
    </form>
    <p class="auth-bottom"><a class="auth-link" href="{{ route('admin.login') }}">Kembali ke login admin</a></p>
@endsection
