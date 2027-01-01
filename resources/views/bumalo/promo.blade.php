@extends('bumalo.layouts.app')
@section('content')
<main class="container studio">
<small>HEMAT BELANJA</small><h1>Promo & voucher</h1>
<div class="rail"><a href="{{ route('products',['flash'=>1]) }}">Flash Sale →</a><a href="{{ route('products',['discounted'=>1]) }}">Lihat sepatu diskon →</a></div>
<div class="row">
@forelse($vouchers as $v)
<section class="col-md-6"><div class="sheet">
<small>{{ $v->name }}</small><h2>{{ $v->code }}</h2>
<p>Hemat {{ $v->type==='percent' || $v->type==='percentage' ? floatval($v->value).'%' : 'Rp '.number_format($v->value,0,',','.') }} · Minimal Rp {{ number_format($v->min_purchase,0,',','.') }}</p>
@if($v->max_discount)<p>Maksimal Rp {{ number_format($v->max_discount,0,',','.') }}</p>@endif
<p>{{ $v->expires_at?'Berakhir '.$v->expires_at->format('d/m/Y'):'Selama kuota tersedia' }}</p>
<button onclick="navigator.clipboard.writeText(this.textContent.split(' ').pop()).then(()=>this.textContent='Tersalin {{ $v->code }}')">Salin {{ $v->code }}</button>
</div></section>
@empty<p>Belum ada voucher aktif.</p>@endforelse
</div></main>
@endsection
