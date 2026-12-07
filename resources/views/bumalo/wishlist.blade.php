@extends('bumalo.layouts.app')

@section('title', 'Favorit Saya | Bumalo.ID')

@section('content')
    <main class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Koleksi Tersimpan</span>
                <h1>Favorit Saya</h1>
                <p>Simpan sepatu incaranmu di sini dan cek kembali stok ukurannya kapan saja.</p>
            </div>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif

            @if ($products->isEmpty())
                <div class="p-5 text-center border rounded" style="border-style: dashed !important; border-radius: 18px !important; background: #fff;">
                    <i class="fa fa-heart-o fa-2x mb-3" style="color: var(--bumalo-accent);"></i>
                    <h2 class="h5 font-weight-bold mb-2">Daftar favoritmu masih kosong</h2>
                    <p class="text-muted mb-4" style="font-size: 13.5px;">Tekan ikon hati pada produk yang kamu suka untuk menyimpannya di sini.</p>
                    <a class="shop-primary-button" style="max-width: 220px;" href="{{ route('products') }}">Jelajahi Katalog</a>
                </div>
            @else
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            @include('bumalo.partials.product-card', [
                                'product' => $product,
                                'wishlistedIds' => $wishlistedIds,
                                'removeCardOnUnwishlist' => true,
                            ])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
@endsection
