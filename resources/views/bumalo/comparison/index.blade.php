@extends('bumalo.layouts.app')

@section('title', 'Perbandingan Produk | Bumalo.id')
@section('meta_description', 'Bandingkan harga, stok ukuran, kategori, dan rating sepatu pilihanmu di Bumalo.id.')

@section('content')
    <style>
        .comparison-empty {
            padding: 60px 24px;
            border: 1px dashed #d5cbc0;
            border-radius: 18px;
            background: #fff;
            text-align: center;
        }
    </style>

    <section class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Bantu pilih yang tepat</span>
                <h1>Perbandingan Produk</h1>
                <p>Pilih hingga 4 sepatu dan bandingkan harga, stok ukuran, serta ratingnya.</p>
            </div>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @if ($products->isEmpty())
                <div class="comparison-empty">
                    <svg class="mb-3" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--bumalo-accent)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="8" height="16" rx="1.5"></rect>
                        <rect x="13" y="4" width="8" height="16" rx="1.5"></rect>
                        <path d="M5.5 9h3M5.5 13h3M15.5 9h3M15.5 13h3"></path>
                    </svg>
                    <h2 class="h5 font-weight-bold">Belum ada produk untuk dibandingkan</h2>
                    <p class="text-muted mb-4">Tambahkan produk dari katalog untuk melihat perbedaannya dalam satu halaman.</p>
                    <a href="{{ route('products') }}" class="nav-pill-btn primary">Jelajahi Katalog</a>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 12px;">
                    <span class="text-muted font-weight-semibold">{{ $products->count() }} dari 4 produk</span>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <a href="{{ route('products') }}" class="nav-pill-btn">Tambah produk lain</a>
                        <form method="POST" action="{{ route('comparison.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="nav-pill-btn">Kosongkan perbandingan</button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive bg-white border rounded">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th scope="col" style="min-width: 150px;">Detail</th>
                                @foreach ($products as $product)
                                    <th scope="col" style="min-width: 220px;">
                                        <a href="{{ route('products.show', $product) }}">
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" style="width: 100%; max-height: 150px; object-fit: contain; border-radius: 10px;">
                                            <span class="d-block mt-2 text-dark">{{ $product->name }}</span>
                                            @if($product->isReferencePhoto())<small>Foto referensi</small>@endif
                                        </a>
                                        <form method="POST" action="{{ route('comparison.destroy', $product) }}" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Hapus dari daftar</button>
                                        </form>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Brand</th>
                                @foreach ($products as $product)
                                    <td>{{ $product->brand ?: '—' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Kategori</th>
                                @foreach ($products as $product)
                                    <td>{{ $product->category ?: '—' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Harga</th>
                                @foreach ($products as $product)
                                    <td>
                                        <strong class="text-danger">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong>
                                        @if ($lowestPrice !== null && (float) $product->price === $lowestPrice)
                                            <span class="d-block badge badge-success mt-1">Harga termurah</span>
                                        @endif
                                        @if ($product->isDiscounted())
                                            <span class="d-block text-muted"><del>Rp {{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</del></span>
                                            <span class="badge badge-danger">Diskon {{ $product->discountPercentage() }}%</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Rating</th>
                                @foreach ($products as $product)
                                    <td>
                                        @if ($product->reviews_count > 0)
                                            <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                            {{ number_format((float) $product->reviews_avg_rating, 1) }} dari {{ $product->reviews_count }} ulasan
                                        @else
                                            Belum ada ulasan
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Total stok</th>
                                @foreach ($products as $product)
                                    <td>{{ number_format($product->stock) }} pasang</td>
                                @endforeach
                            </tr>
                            @foreach ($sizeRows as $size)
                                <tr>
                                    <th scope="row">Ukuran EU {{ $size }}</th>
                                    @foreach ($products as $product)
                                        @php($productSizes = $stockBySize->get($product->id, []))
                                        <td>
                                            @if (array_key_exists($size, $productSizes))
                                                @if ($productSizes[$size] > 0)
                                                    <span class="badge badge-success">{{ $productSizes[$size] }} pasang</span>
                                                @else
                                                    <span class="badge badge-secondary">Habis</span>
                                                @endif
                                            @else
                                                <span class="text-muted">Tidak tersedia</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
