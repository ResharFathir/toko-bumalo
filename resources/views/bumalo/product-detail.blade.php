@extends('bumalo.layouts.app')

@section('title', $product->name.' | Bumalo.id')
@section('meta_description', $product->description ?: $product->name.' oleh '.$product->brand.' tersedia di Bumalo.id.')

@section('content')
    @php
        $defaultSize = collect($sizeOptions)->first(fn ($option) => $option['stock'] > 0);
        $hasStock = $defaultSize !== null;
        $selectedSize = old('size', $defaultSize['size'] ?? ($sizeOptions[0]['size'] ?? ''));
    @endphp
    <style>
        .detail-layout { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr); gap: clamp(28px, 5vw, 68px); align-items: start; }
        .detail-gallery { position: sticky; top: 96px; }
        .detail-photo {
            overflow: hidden;
            background: var(--bumalo-paper);
        }
        .detail-photo img { mix-blend-mode: multiply; display: block; width: 100%; aspect-ratio: 1 / 0.96; object-fit: contain; transition: transform .4s ease; }
        .detail-photo:hover img { transform: scale(1.04); }

        .detail-breadcrumb { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; color: var(--bumalo-muted); font-size: 13px; }
        .detail-breadcrumb a { color: var(--bumalo-accent); font-weight: 600; }
        .detail-brand-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
        .detail-brand { color: var(--bumalo-accent); font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; margin: 0; }
        .detail-rating-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: 999px; background: #fff8eb; border: 1px solid #f4dfb4;
            font-size: 12px; font-weight: 700; color: #7e520a;
        }
        .detail-rating-pill i { color: #e29524; }
        .detail-title { margin: 0 0 10px; font: 400 clamp(30px, 3.6vw, 44px)/1.16 Anton, sans-serif; text-transform: uppercase; }
        .detail-price { font-size: 26px; font-weight: 800; color: var(--bumalo-accent); margin-bottom: 18px; display: block; }
        .detail-desc { color: var(--bumalo-muted); font-size: 14.5px; line-height: 1.8; margin-bottom: 22px; white-space: pre-line; }

        .detail-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .detail-badge-chip {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 12px; border-radius: 3px; border: 1px solid var(--bumalo-border); background: #fff;
            font-size: 12px; font-weight: 600; color: #4c4842;
        }

        .detail-form-box { padding: 24px; border-radius: 3px; border: 1px solid var(--bumalo-border); background: #fff; }
        .size-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
        .size-header label { font-size: 13px; font-weight: 700; margin: 0; }
        .size-guide-btn {
            border: 0; background: transparent; color: var(--bumalo-accent); font-size: 12.5px; font-weight: 700; cursor: pointer; padding: 0;
        }
        .size-guide-btn:hover { text-decoration: underline; }
        .size-pills { display: grid; grid-template-columns: repeat(auto-fill, minmax(78px, 1fr)); gap: 9px; margin-bottom: 18px; }
        .size-pill-option { position: relative; }
        .size-pill-option input { position: absolute; opacity: 0; pointer-events: none; }
        .size-pill-label {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 10px 8px; border: 1.5px solid var(--bumalo-border); border-radius: 11px;
            background: var(--bumalo-cream); cursor: pointer; text-align: center; transition: all .18s ease;
            margin: 0;
        }
        .size-pill-label strong { font-size: 14px; font-weight: 700; color: var(--bumalo-ink); }
        .size-pill-label span { font-size: 10.5px; color: var(--bumalo-muted); margin-top: 2px; }
        .size-pill-option input:checked + .size-pill-label {
            border-color: var(--bumalo-ink); background: var(--bumalo-ink); color: #fff;
        }
        .size-pill-option input:checked + .size-pill-label strong,
        .size-pill-option input:checked + .size-pill-label span { color: #fff; }
        .size-pill-option input:disabled + .size-pill-label { opacity: .42; cursor: not-allowed; text-decoration: line-through; }

        .qty-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 18px; }
        .qty-stepper {
            display: inline-flex; align-items: center; border: 1px solid var(--bumalo-border); border-radius: 11px; overflow: hidden; background: var(--bumalo-cream);
        }
        .qty-stepper button {
            width: 40px; height: 42px; border: 0; background: transparent; font-size: 16px; font-weight: 700; color: var(--bumalo-ink); cursor: pointer;
        }
        .qty-stepper button:hover { background: var(--bumalo-paper); }
        .qty-stepper input {
            width: 52px; height: 42px; border: 0; background: transparent; text-align: center; font-weight: 700; font-size: 14px; color: var(--bumalo-ink);
        }
        .detail-cta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .detail-sub-actions { display: flex; gap: 10px; margin-top: 12px; }
        .detail-outline-btn {
            flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            height: 42px; border-radius: 3px; border: 1px solid var(--bumalo-border); background: #fff;
            font-size: 12.5px; font-weight: 700; color: var(--bumalo-ink); cursor: pointer;
        }
        .detail-outline-btn:hover { border-color: var(--bumalo-accent); color: var(--bumalo-accent); }
        .detail-outline-btn.is-active { background: #fff0f0; border-color: #f4bebe; color: #d63c3c; }

        /* Reviews */
        .reviews-section { margin-top: 64px; padding-top: 48px; border-top: 1px solid var(--bumalo-border); }
        .reviews-grid { display: grid; grid-template-columns: 340px minmax(0, 1fr); gap: 28px; align-items: start; }
        .review-summary-card, .review-form-card, .review-item-card {
            padding: 22px; border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff;
        }
        .review-big-score { font-size: 44px; font-weight: 800; line-height: 1; color: var(--bumalo-ink); }
        .review-stars { color: #e29524; font-size: 14px; }
        .review-list { display: grid; gap: 14px; }
        .review-verified {
            display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px;
            border-radius: 999px; background: #eaf7ef; color: #1f7a4c; font-size: 10.5px; font-weight: 700;
        }
        .star-picker { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 6px; margin: 6px 0 14px; }
        .star-picker input { display: none; }
        .star-picker label { font-size: 24px; color: #d8d0c6; cursor: pointer; margin: 0; }
        .star-picker input:checked ~ label,
        .star-picker label:hover,
        .star-picker label:hover ~ label { color: #e29524; }

        @media (max-width: 991px) {
            .detail-layout, .reviews-grid { grid-template-columns: 1fr; }
            .detail-gallery { position: static; }
        }
        @media (max-width: 575px) {
            .detail-cta-grid { grid-template-columns: 1fr; }
        }
    </style>

    <main class="shop-page">
        <div class="container">
            <nav class="detail-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('products', ['category' => $product->category]) }}">{{ $product->category }}</a>
                <span>/</span>
                <span>{{ $product->name }}</span>
            </nav>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <div class="detail-layout">
                <div class="detail-gallery">
                    <div class="detail-photo">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                    </div>
                    @if($product->gallery)
                        <div class="photo-strip">
                            @foreach($product->galleryUrls() as $url)
                                <button type="button" aria-pressed="{{ $loop->first?'true':'false' }}" aria-label="Gambar {{ $loop->iteration }}"><img src="{{ $url }}" alt=""></button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <section aria-labelledby="product-name">
                    <div class="detail-brand-row">
                        <p class="detail-brand">{{ $product->brand }} · {{ $product->category }}</p>
                        @if ($reviewCount > 0)
                            <a href="#ulasan-produk" class="detail-rating-pill">
                                <i class="fa fa-star"></i> {{ number_format($averageRating, 1) }} ({{ $reviewCount }} ulasan)
                            </a>
                        @endif
                    </div>

                    @if($product->sport)<a class="sport-tag" href="{{ route('products',['sport'=>$product->sport]) }}">{{ $product->sport }} ↗</a>@endif
                    <h1 id="product-name" class="detail-title">{{ $product->name }}</h1>
                    <div class="d-flex flex-wrap align-items-baseline" style="gap: 10px;">
                        <span class="detail-price">Rp {{ number_format((float) $product->sellingPrice(), 0, ',', '.') }}</span>
                        @if ($product->isDiscounted())
                            <del class="text-muted" style="font-size: 15px;">Rp {{ number_format((float) $product->originalPrice(), 0, ',', '.') }}</del>
                            <span class="badge badge-danger">Diskon {{ $product->discountPercentage() }}%</span>
                        @endif
                    </div>

                    @if($product->flashActive())<span class="sale-time" data-deadline="{{ $product->flash_end->timestamp }}">Flash Sale</span>@endif
                    @if($variants->isNotEmpty())
                        <div class="variant-options"><b>Warna</b>
                            @foreach($variants as $variant)
                                <a href="{{ route('products.show',$variant) }}" @if($variant->is($product)) aria-current="page" @endif>{{ $variant->color }}{{ $variant->stock ? '' : ' · Habis' }}</a>
                            @endforeach
                        </div>
                    @endif
                    <p class="detail-desc">{{ $product->description ?: 'Sepatu pilihan Bumalo.id untuk kenyamanan dan performa di setiap langkahmu.' }}</p>

                    <div class="detail-badges">
                        <span class="detail-badge-chip">
                            <i class="fa fa-cubes" style="color: var(--bumalo-accent);"></i>
                            {{ $product->stock > 0 ? 'Total stok '.$product->stock.' pasang' : 'Stok habis' }}
                        </span>
                        <span class="detail-badge-chip">
                            <i class="fa fa-check-circle" style="color: var(--bumalo-success);"></i> Siap kirim dari Pekanbaru
                        </span>
                    </div>

                    <div class="detail-form-box">
                        <form method="POST" action="{{ route('cart.items.store') }}" data-product-order-form>
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="size-header">
                                <label>Pilih Ukuran (EU)</label>
                                <button type="button" class="size-guide-btn" data-toggle="modal" data-target="#sizeGuideModal">
                                    <i class="fa fa-arrows-h mr-1"></i> Panduan Ukuran
                                </button>
                            </div>

                            <div class="size-pills">
                                @foreach ($sizeOptions as $option)
                                    @php($isDisabled = $option['stock'] < 1)
                                    <div class="size-pill-option">
                                        <input
                                            type="radio"
                                            name="size"
                                            id="size-{{ $loop->index }}"
                                            value="{{ $option['size'] }}"
                                            data-stock="{{ $option['stock'] }}"
                                            @checked($option['size'] === $selectedSize && ! $isDisabled)
                                            @disabled($isDisabled)
                                            required
                                        >
                                        <label class="size-pill-label" for="size-{{ $loop->index }}">
                                            <strong>{{ $option['size'] }}</strong>
                                            <span>{{ $option['stock'] > 0 ? $option['stock'].' psg' : 'Habis' }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="qty-row">
                                <div>
                                    <strong style="font-size: 13px; display: block;">Jumlah</strong>
                                    <span style="font-size: 12px; color: var(--bumalo-muted);" data-stock-hint>
                                        {{ $hasStock ? 'Tersedia '.$defaultSize['stock'].' pasang untuk ukuran '.$defaultSize['size'] : 'Stok ukuran habis' }}
                                    </span>
                                </div>
                                <div class="qty-stepper">
                                    <button type="button" data-qty-minus aria-label="Kurangi jumlah">−</button>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $defaultSize['stock'] ?? 1) }}" required data-quantity-input>
                                    <button type="button" data-qty-plus aria-label="Tambah jumlah">+</button>
                                </div>
                            </div>

                            <div class="detail-cta-grid">
                                <button class="shop-primary-button" type="submit" @disabled(! $hasStock)>
                                    <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                                </button>
                                <button class="shop-secondary-button mt-0" style="min-height: 46px;" type="submit" name="buy_now" value="1" @disabled(! $hasStock)>
                                    <i class="fa fa-bolt"></i> Beli Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="detail-sub-actions">
                            @auth
                                <button
                                    type="button"
                                    class="detail-outline-btn {{ $isWishlisted ? 'is-active' : '' }}"
                                    data-wishlist-toggle
                                    data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                                >
                                    <i class="fa {{ $isWishlisted ? 'fa-heart' : 'fa-heart-o' }}"></i> Simpan Favorit
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="detail-outline-btn">
                                    <i class="fa fa-heart-o"></i> Simpan Favorit
                                </a>
                            @endauth
                        </div>

                        @php($soldOutSizes = collect($sizeOptions)->where('stock', 0))
                        @if ($soldOutSizes->isNotEmpty())
                            <form method="POST" action="{{ route('stock-alerts.store', $product) }}" class="mt-4 p-3" style="border: 1px solid var(--bumalo-border); border-radius: 12px; background: var(--bumalo-paper);">
                                @csrf
                                <strong style="display: block; margin-bottom: 5px;">Minta pemberitahuan restock</strong>
                                <p class="text-muted mb-3" style="font-size: 12px;">Gunakan email akunmu untuk memantau stok di <a href="{{ route('account') }}">Notifikasi & Alamat</a>.</p>
                                <label class="d-block mb-2" for="stock-alert-size" style="font-size: 12px; font-weight: 700;">Ukuran yang habis</label>
                                <select id="stock-alert-size" name="size" class="form-control mb-2" required>
                                    @foreach ($soldOutSizes as $option)
                                        <option value="{{ $option['size'] }}" @selected(old('size') === $option['size'])>EU {{ $option['size'] }}</option>
                                    @endforeach
                                </select>
                                <label class="d-block mb-2" for="stock-alert-email" style="font-size: 12px; font-weight: 700;">Email</label>
                                <input id="stock-alert-email" type="email" name="email" class="form-control mb-3" value="{{ old('email', auth()->user()?->email) }}" maxlength="255" required>
                                <button type="submit" class="shop-secondary-button mt-0" style="min-height: 42px;">Kirim permintaan restock</button>
                            </form>
                        @endif
                    </div>
                </section>
            </div>

            <!-- Reviews Section -->
            <section id="ulasan-produk" class="reviews-section">
                <div class="shop-page-heading mb-4">
                    <span class="eyebrow">Ulasan Pelanggan</span>
                    <h2 class="h3 font-weight-bold mb-1">Bagaimana pengalaman memakai {{ $product->name }}?</h2>
                </div>

                <div class="reviews-grid">
                    <div>
                        <div class="review-summary-card mb-4">
                            <div class="d-flex align-items-center" style="gap: 16px;">
                                <div class="review-big-score">{{ $reviewCount > 0 ? number_format($averageRating, 1) : '0.0' }}</div>
                                <div>
                                    <div class="review-stars mb-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa {{ $i <= round($averageRating) ? 'fa-star' : 'fa-star-o' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-muted" style="font-size: 13px;">Berdasarkan {{ $reviewCount }} ulasan pelanggan</span>
                                </div>
                            </div>
                        </div>

                        <div class="review-form-card">
                            <h3 class="h6 font-weight-bold mb-2">{{ $userReview ? 'Perbarui Ulasanmu' : 'Tulis Ulasan' }}</h3>
                            @auth
                                <form method="POST" action="{{ route('reviews.store', $product) }}">
                                    @csrf
                                    <div class="star-picker" aria-label="Pilih rating bintang">
                                        @for ($star = 5; $star >= 1; $star--)
                                            <input type="radio" id="star-{{ $star }}" name="rating" value="{{ $star }}" @checked((int) old('rating', $userReview?->rating ?? 5) === $star)>
                                            <label for="star-{{ $star }}" title="{{ $star }} bintang"><i class="fa fa-star"></i></label>
                                        @endfor
                                    </div>
                                    <div class="form-group mb-3">
                                        <textarea name="comment" rows="3" class="form-control" style="border-radius: 3px; font-size: 13px;" placeholder="Ceritakan kenyamanan, ukuran, atau kualitas bahan..." maxlength="1000">{{ old('comment', $userReview?->comment) }}</textarea>
                                    </div>
                                    <button type="submit" class="shop-primary-button" style="min-height: 42px;">
                                        {{ $userReview ? 'Simpan Perubahan Ulasan' : 'Kirim Ulasan' }}
                                    </button>
                                </form>
                            @else
                                <p class="text-muted mb-3" style="font-size: 13px;">Masuk ke akunmu untuk memberikan rating dan ulasan produk ini.</p>
                                <a href="{{ route('login') }}" class="shop-secondary-button mt-0" style="min-height: 42px;">Masuk untuk Mengulas</a>
                            @endauth
                        </div>
                    </div>

                    <div class="review-list">
                        @forelse ($reviews as $review)
                            <article class="review-item-card">
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <strong style="font-size: 14px;">{{ $review->user?->name ?? 'Pelanggan Bumalo' }}</strong>
                                        @if ($review->is_verified_purchase)
                                            <span class="review-verified"><i class="fa fa-check-circle"></i> Pembeli Terverifikasi</span>
                                        @endif
                                    </div>
                                    <span class="text-muted" style="font-size: 12px;">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="review-stars mb-2" style="font-size: 13px;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa {{ $i <= $review->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                                    @endfor
                                </div>
                                @if ($review->comment)
                                    <p class="mb-0" style="font-size: 13.5px; color: #46423d; line-height: 1.7;">{{ $review->comment }}</p>
                                @endif
                            </article>
                        @empty
                            <div class="review-item-card text-center py-5">
                                <i class="fa fa-comment-o fa-2x mb-2" style="color: var(--bumalo-accent);"></i>
                                <p class="mb-0 text-muted" style="font-size: 13.5px;">Belum ada ulasan untuk produk ini. Jadilah yang pertama mengulas!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <!-- Related Products -->
            @if ($relatedProducts->isNotEmpty())
                <section class="reviews-section">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <span class="eyebrow" style="color: var(--bumalo-accent); font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase;">Rekomendasi</span>
                            <h2 class="h4 font-weight-bold mt-1 mb-0">Produk serupa yang mungkin kamu suka</h2>
                        </div>
                        <a href="{{ route('products', ['category' => $product->category]) }}" class="font-weight-bold" style="color: var(--bumalo-accent); font-size: 13px;">Lihat kategori →</a>
                    </div>
                    <div class="row">
                        @foreach ($relatedProducts as $related)
                            <div class="col-lg-3 col-sm-6 mb-4">
                                @include('bumalo.partials.product-card', ['product' => $related, 'wishlistedIds' => $wishlistedIds])
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <!-- Size Chart Modal -->
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" role="dialog" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 3px; border: 0; overflow: hidden;">
                <div class="modal-header" style="background: var(--bumalo-paper); border-bottom: 1px solid var(--bumalo-border);">
                    <h5 class="modal-title font-weight-bold" id="sizeGuideModalLabel">Panduan Ukuran Sepatu (EU)</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted mb-3" style="font-size: 13px;">Ukur panjang telapak kakimu dari tumit hingga ujung jari terpanjang, lalu cocokkan dengan tabel berikut:</p>
                    <div class="p-3 mb-3" style="border: 1px solid var(--bumalo-border); border-radius: 12px; background: var(--bumalo-paper);">
                        <label for="usual-shoe-size" class="font-weight-bold" style="font-size: 13px;">Konversi ukuran yang biasa dipakai</label>
                        <select id="usual-shoe-size" class="form-control mb-2" data-usual-shoe-size>
                            <option value="">Pilih ukuran EU atau US</option>
                            <option value="EU 37|US 6.5">EU 37 / US 6.5</option>
                            <option value="EU 38|US 7">EU 38 / US 7</option>
                            <option value="EU 39|US 7.5">EU 39 / US 7.5</option>
                            <option value="EU 40|US 8">EU 40 / US 8</option>
                            <option value="EU 41|US 8.5">EU 41 / US 8.5</option>
                            <option value="EU 42|US 9">EU 42 / US 9</option>
                            <option value="EU 43|US 10">EU 43 / US 10</option>
                            <option value="EU 44|US 10.5">EU 44 / US 10.5</option>
                        </select>
                        <p class="mb-3" style="font-size: 12px;" aria-live="polite" data-usual-size-result></p>

                        <label for="foot-length" class="font-weight-bold" style="font-size: 13px;">Rekomendasi dari panjang kaki (cm)</label>
                        <div class="d-flex" style="gap: 8px;">
                            <input id="foot-length" type="number" class="form-control" min="18" max="27.5" step="0.1" placeholder="Contoh: 25.0" data-foot-length>
                            <button type="button" class="shop-primary-button" style="min-width: 115px; min-height: 42px;" data-size-recommend>Hitung</button>
                        </div>
                        <p class="mt-2 mb-0" style="font-size: 12px;" aria-live="polite" data-foot-length-result></p>
                    </div>
                    <p class="text-muted mb-3" style="font-size: 12px;">Perkiraan bersifat umum. Bentuk kaki dan ukuran tiap merek dapat berbeda; cek panduan khusus merek bila tersedia.</p>
                    <table class="table table-sm table-bordered mb-0" style="font-size: 13px;">
                        <thead class="thead-light">
                            <tr><th>EU</th><th>US</th><th>Panjang Kaki (cm)</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>29 – 33 (Anak)</td><td>11.5C – 2Y</td><td>18.0 – 20.5 cm</td></tr>
                            <tr><td>37</td><td>6.5</td><td>23.5 cm</td></tr>
                            <tr><td>38</td><td>7</td><td>24.0 cm</td></tr>
                            <tr><td>39</td><td>7.5</td><td>24.5 cm</td></tr>
                            <tr><td>40</td><td>8</td><td>25.5 cm</td></tr>
                            <tr><td>41</td><td>8.5</td><td>26.0 cm</td></tr>
                            <tr><td>42</td><td>9</td><td>26.5 cm</td></tr>
                            <tr><td>43</td><td>10</td><td>27.5 cm</td></tr>
                            <tr><td>44</td><td>10.5</td><td>28.0 cm</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const radios = document.querySelectorAll('input[name="size"]');
            const qtyInput = document.querySelector('[data-quantity-input]');
            const stockHint = document.querySelector('[data-stock-hint]');
            const minusBtn = document.querySelector('[data-qty-minus]');
            const plusBtn = document.querySelector('[data-qty-plus]');

            if (!qtyInput || radios.length === 0) return;

            const syncStock = () => {
                const checked = document.querySelector('input[name="size"]:checked');
                const stock = Number(checked?.dataset.stock ?? 0);
                const size = checked?.value ?? '';
                const maxQty = Math.max(1, stock);
                qtyInput.max = String(maxQty);

                if (Number(qtyInput.value) > maxQty) {
                    qtyInput.value = String(maxQty);
                }
                if (stockHint && size) {
                    stockHint.textContent = stock > 0
                        ? `Tersedia ${stock} pasang untuk ukuran ${size}`
                        : `Ukuran ${size} sedang habis`;
                }
            };

            radios.forEach((radio) => radio.addEventListener('change', syncStock));
            minusBtn?.addEventListener('click', () => {
                const val = Number(qtyInput.value) || 1;
                if (val > 1) qtyInput.value = String(val - 1);
            });
            plusBtn?.addEventListener('click', () => {
                const val = Number(qtyInput.value) || 1;
                const max = Number(qtyInput.max) || 99;
                if (val < max) qtyInput.value = String(val + 1);
            });

            syncStock();
        })();

        (() => {
            const conversions = [
                { eu: 37, us: '6.5', cm: 23.5 },
                { eu: 38, us: '7', cm: 24 },
                { eu: 39, us: '7.5', cm: 24.5 },
                { eu: 40, us: '8', cm: 25.5 },
                { eu: 41, us: '8.5', cm: 26 },
                { eu: 42, us: '9', cm: 26.5 },
                { eu: 43, us: '10', cm: 27.5 },
                { eu: 44, us: '10.5', cm: 28 },
            ];
            const usualSize = document.querySelector('[data-usual-shoe-size]');
            const usualResult = document.querySelector('[data-usual-size-result]');
            const footLength = document.querySelector('[data-foot-length]');
            const footResult = document.querySelector('[data-foot-length-result]');
            const recommendButton = document.querySelector('[data-size-recommend]');

            usualSize?.addEventListener('change', () => {
                if (!usualResult) return;
                usualResult.textContent = usualSize.value
                    ? `Konversi perkiraan: ${usualSize.value.replace('|', ' = ')}.`
                    : '';
            });

            recommendButton?.addEventListener('click', () => {
                const length = Number(footLength?.value);

                if (!footResult) return;
                if (!Number.isFinite(length) || length < 18 || length > 27.5 || (length > 20.5 && length < 23)) {
                    footResult.textContent = 'Masukkan 18–20,5 cm untuk anak atau 23–27,5 cm untuk dewasa.';
                    return;
                }

                if (length <= 20.5) {
                    const childSize = Math.round(29 + ((length - 18) / 2.5) * 4);
                    footResult.textContent = `Rekomendasi perkiraan anak: EU ${childSize} (rentang tabel EU 29–33).`;
                    return;
                }

                const targetLength = length + 0.5;
                const recommended = conversions.reduce((closest, option) =>
                    Math.abs(option.cm - targetLength) < Math.abs(closest.cm - targetLength) ? option : closest
                );
                footResult.textContent = `Rekomendasi perkiraan: EU ${recommended.eu} (US ${recommended.us}).`;
            });
        })();
    </script>
@endpush
