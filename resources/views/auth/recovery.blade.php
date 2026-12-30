@extends('auth.layout')
@section('title','Pemulihan akun')
@section('auth-content')
<h1 class="auth-title">Pulihkan akun</h1>
<p class="auth-copy">Minta admin toko membuat kode di menu Pelanggan setelah memeriksa identitasmu. Kode berlaku 60 menit dan hanya bisa dipakai sekali.</p>
@if($errors->any())<div class="auth-alert">{{ $errors->first() }}</div>@endif
<form method="post" class="auth-form" action="{{ route('recovery.reset') }}">@csrf
@foreach(['email'=>'Email','token'=>'Kode dari admin','password'=>'Kata sandi baru (minimal 8 karakter)','password_confirmation'=>'Ulangi kata sandi'] as $key=>$label)
<label class="auth-field">{{ $label }}<input class="auth-input" name="{{ $key }}" type="{{ str_starts_with($key,'password')?'password':'text' }}" required></label>
@endforeach
<button class="btn btn-primary auth-submit">Simpan kata sandi</button></form>
<p class="auth-bottom"><a href="{{ route('login') }}">Kembali masuk</a></p>
@endsection
