@extends('bumalo.layouts.app')

@section('title', $search !== '' ? 'Hasil pencarian '.$search.' | Bumalo.ID' : 'Katalog Sepatu | Bumalo.ID')
@section('meta_description', 'Cari sepatu berdasarkan nama, brand, kategori, ukuran, dan harga di katalog Bumalo.ID.')

@section('content')
    <style>
        .catalog-hero {
            padding: 46px 0 36px;
            background: var(--bumalo-paper);
            border-bottom: 1px solid var(--bumalo-border);
        }
        .catalog-hero .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--bumalo-accent);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }
        .catalog-hero h1 { margin: 8px 0; font-size: clamp(28px, 3.6vw, 42px); font-weight: 800; letter-spacing: -.035em; }
        .catalog-hero p { margin: 0; color: var(--bumalo-muted); font-size: 14.5px; }

        .catalog-category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px;
        }
        .catalog-pill {
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid #dfd7cc;
            background: #fff;
            color: #46423d;
            font-size: 13px;
            font-weight: 600;
        }
        .catalog-pill:hover,
        .catalog-pill.active {
            background: var(--bumalo-ink);
            border-color: var(--bumalo-ink);
            color: #fff;
        }

        .catalog-body { padding: 36px 0 80px; }
        .catalog-filter-card {
            padding: 18px;
            border: 1px solid var(--bumalo-border);
            border-radius: 16px;
            background: #fff;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(30, 29, 26, .04);
        }
        .catalog-filter-grid {
            display: grid;
            grid-template-columns: minmax(200px, 1.8fr) repeat(3, minmax(120px, 1fr)) minmax(150px, 1fr) repeat(2, minmax(120px, .8fr)) auto;
            gap: 10px;
            align-items: center;
        }
        .catalog-filter-grid input[type="search"],
        .catalog-filter-grid input[type="number"],
        .catalog-filter-grid select {
            height: 44px;
            width: 100%;
            padding: 0 12px;
            border: 1px solid var(--bumalo-border);
            border-radius: 10px;
            background: var(--bumalo-cream);
            color: var(--bumalo-ink);
            font-size: 13px;
            font-weight: 500;
        }
        .catalog-filter-grid button {
            height: 44px;
            padding: 0 18px;
            border: 0;
            border-radius: 10px;
            background: var(--bumalo-ink);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .catalog-filter-grid button:hover { background: var(--bumalo-accent); }
        .catalog-filter-extra {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #f0ebe4;
            font-size: 13px;
        }
        .catalog-stock-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--bumalo-ink);
            margin: 0;
            cursor: pointer;
        }
        .catalog-stock-check input { accent-color: var(--bumalo-accent); width: 16px; height: 16px; }
        .catalog-reset-link { color: var(--bumalo-accent); font-weight: 700; font-size: 12.5px; }
        .catalog-empty {
            padding: 60px 24px;
            border: 1px dashed #d5cbc0;
            border-radius: 18px;
            background: #fff;
            text-align: center;
        }

        @media (max-width: 1280px) {
            .catalog-filter-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .catalog-filter-grid .filter-q { grid-column: 1 / -1; }
        }
        @media (max-width: 640px) {
            .catalog-filter-grid { grid-template-columns: 1fr; }
        }
    </style>

    <section class="catalog-hero">
        <div class="container">
            <span class="eyebrow">Koleksi Bumalo.ID</span>
            @if ($search !== '')
                <h1>Hasil pencarian “{{ $search }}”</h1>
                <p>Temukan sepatu yang sesuai dengan kata kunci dan filter pilihanmu.</p>
            @elseif ($category !== '' || $brand !== '')
                <h1>{{ $category !== '' ? 'Koleksi '.$category : 'Brand '.$brand }}</h1>
                <p>{{ $brand !== '' && $category !== '' ? 'Pilihan '.$brand.' untuk kategori '.$category.'.' : 'Sepatu pilihan dengan ketersediaan stok ukuran yang transparan.' }}</p>
            @else
                <h1>Semua Koleksi Sepatu</h1>
                <p>Jelajahi sepatu olahraga dan kasual untuk pria, wanita, anak-anak, dan unisex.</p>
            @endif

            @php
                $preservedFilters = array_filter([
                    'q' => $search,
                    'brand' => $brand,
                    'size' => $size,
                    'min_price' => $minPrice,
                    'max_price' => $maxPrice,
                    'in_stock' => $inStockOnly ? 1 : null,
                    'discounted' => $discountedOnly ? 1 : null,
                    'sort' => $sort !== 'latest' ? $sort : null,
                ], fn ($value) => $value !== null && $value !== '');
            @endphp
            <div class="catalog-category-pills">
                <a href="{{ route('products', $preservedFilters) }}"
                   class="catalog-pill {{ $category === '' ? 'active' : '' }}">Semua</a>
                @foreach (['Pria', 'Wanita', 'Anak-anak', 'Unisex'] as $catOption)
                    <a href="{{ route('products', $preservedFilters + ['category' => $catOption]) }}"
                       class="catalog-pill {{ $category === $catOption ? 'active' : '' }}">{{ $catOption }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="catalog-body">
        <div class="container">
            <form class="catalog-filter-card" method="GET" action="{{ route('products') }}" role="search">
                <div class="catalog-filter-grid">
                    <input class="filter-q" type="search" name="q" value="{{ $search }}" placeholder="Cari nama sepatu, brand, atau deskripsi..." aria-label="Cari produk" maxlength="120">

                    <select name="brand" aria-label="Filter brand">
                        <option value="">Semua Brand</option>
                        @foreach ($brands as $brandOption)
                            <option value="{{ $brandOption }}" @selected($brand === $brandOption)>{{ $brandOption }}</option>
                        @endforeach
                    </select>

                    <select name="category" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach (['Pria', 'Wanita', 'Anak-anak', 'Unisex'] as $categoryOption)
                            <option value="{{ $categoryOption }}" @selected($category === $categoryOption)>{{ $categoryOption }}</option>
                        @endforeach
                    </select>

                    <select name="size" aria-label="Filter ukuran">
                        <option value="">Semua Ukuran</option>
                        @foreach ($availableSizes as $sizeOption)
                            <option value="{{ $sizeOption }}" @selected($size === $sizeOption)>Ukuran {{ $sizeOption }}</option>
                        @endforeach
                    </select>

                    <select name="sort" aria-label="Urutkan produk">
                        <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                        <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
                    </select>

                    <input type="number" name="min_price" value="{{ $minPrice }}" min="0" step="1000" placeholder="Min. harga" aria-label="Harga minimum">
                    <input type="number" name="max_price" value="{{ $maxPrice }}" min="0" step="1000" placeholder="Maks. harga" aria-label="Harga maksimum">

                    <button type="submit"><i class="fa fa-filter mr-1"></i> Terapkan</button>
                </div>

                @error('max_price')
                    <div class="text-danger mt-2" role="alert">{{ $message }}</div>
                @enderror

                <div class="catalog-filter-extra">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 16px;">
                        <label class="catalog-stock-check">
                            <input type="checkbox" name="in_stock" value="1" @checked($inStockOnly) onchange="this.form.submit()">
                            Hanya tampilkan stok tersedia
                        </label>
                        <label class="catalog-stock-check">
                            <input type="checkbox" name="discounted" value="1" @checked($discountedOnly) onchange="this.form.submit()">
                            Hanya tampilkan produk diskon
                        </label>
                        @if ($search !== '' || $category !== '' || $brand !== '' || $size !== '' || $minPrice !== null || $maxPrice !== null || $inStockOnly || $discountedOnly || $sort !== 'latest')
                            <a href="{{ route('products') }}" class="catalog-reset-link"><i class="fa fa-times-circle mr-1"></i>Reset semua filter</a>
                        @endif
                    </div>
                    <span class="text-muted font-weight-semibold">{{ number_format($products->total()) }} produk ditemukan</span>
                </div>
            </form>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            <div class="row">
                @forelse ($products as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        @include('bumalo.partials.product-card', ['product' => $product, 'wishlistedIds' => $wishlistedIds])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="catalog-empty">
                            <i class="fa fa-search fa-2x mb-3" style="color: var(--bumalo-accent);"></i>
                            <h2 class="h5 font-weight-bold">Produk belum ditemukan</h2>
                            <p class="text-muted mb-4">Coba ubah kata kunci pencarian atau hapus beberapa filter yang aktif.</p>
                            <a href="{{ route('products') }}" class="nav-pill-btn primary">Lihat Semua Produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="d-flex justify-content-center mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </section>
@endsection
