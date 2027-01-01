@extends('auth.layout')
@section('title','Pemulihan akun')
@section('auth-content')
<h1 class="auth-title">Pulihkan akun</h1>
@if($errors->any())<div class="auth-alert">{{ $errors->first() }}</div>@endif
@if(session('status'))<p class="auth-status">{{ session('status') }}</p>@endif
@if(!request()->route('token'))
    <p class="auth-copy">Masukkan email pelanggan untuk mendapatkan tautan penggantian kata sandi.</p>
    <form class="auth-form" method="post" action="{{ route('recovery.email') }}">
        @csrf
        <label class="auth-field">Email<input class="auth-input" type="email" name="email" required autocomplete="email"></label>
        <button class="auth-submit">Kirim tautan pemulihan</button>
    </form>
    @if(config('mail.default')==='log')<p class="auth-copy">Mode lokal mencatat email di log. Kamu juga bisa meminta kode kepada admin.</p>@endif
@endif
<details style="margin-top:20px" @if(request()->route('token') || $errors->any()) open @endif>
    <summary>{{ request()->route('token')?'Atur kata sandi baru':'Gunakan kode dari admin' }}</summary>
    <form method="post" class="auth-form" action="{{ route('recovery.reset') }}">
        @csrf
        <label class="auth-field">Email<input class="auth-input" type="email" name="email" required value="{{ old('email',request()->string('email')) }}"></label>
        @if(request()->route('token'))
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
        @else
            <label class="auth-field">Kode pemulihan<input class="auth-input" name="token" required></label>
        @endif
        <label class="auth-field">Kata sandi baru<input type="password" class="auth-input" name="password" minlength="8" required autocomplete="new-password"></label>
        <label class="auth-field">Ulangi kata sandi<input type="password" class="auth-input" name="password_confirmation" required autocomplete="new-password"></label>
        <button class="auth-submit">Simpan kata sandi</button>
    </form>
</details>
<p class="auth-bottom"><a href="{{ route('login') }}">Kembali masuk</a></p>
@endsection
