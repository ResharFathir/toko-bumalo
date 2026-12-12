@extends('bumalo.layouts.app')

@section('title', 'Bumalo.ID | Sepatu Nyaman untuk Setiap Langkah')
@section('meta_description', 'Temukan sepatu olahraga pria, wanita, dan anak di Bumalo.ID. Koleksi terkurasi, stok ukuran real-time, dan promo menarik.')

@section('content')
    <style>
        .home-hero {
            position: relative;
            overflow: hidden;
            padding: 64px 0 76px;
            background:
                radial-gradient(circle at 86% 18%, rgba(182, 92, 55, .14), transparent 34%),
                radial-gradient(circle at 12% 88%, rgba(30, 29, 26, .05), transparent 32%),
                var(--bumalo-paper);
        }
        .home-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 16px;
            color: var(--bumalo-accent);
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .home-eyebrow::before { width: 24px; height: 1.5px; background: currentColor; content: ''; }
        .home-hero h1 {
            margin: 0 0 18px;
            font-size: clamp(36px, 4.8vw, 60px);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.06;
            color: var(--bumalo-ink);
        }
        .home-hero h1 span { color: var(--bumalo-accent); }
        .home-hero-lead {
            max-width: 500px;
            margin: 0 0 26px;
            color: var(--bumalo-muted);
            font-size: 15.5px;
            line-height: 1.75;
        }
        .home-search {
            display: flex;
            max-width: 530px;
            gap: 8px;
            padding: 7px;
            border: 1px solid #e3dbd1;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 38px rgba(30, 29, 26, .08);
        }
        .home-search input {
            min-width: 0;
            flex: 1;
            height: 46px;
            padding: 0 14px;
            border: 0;
            outline: 0;
            font-size: 14px;
            color: var(--bumalo-ink);
            background: transparent;
        }
        .home-search button {
            height: 46px;
            padding: 0 22px;
            border: 0;
            border-radius: 10px;
            background: var(--bumalo-ink);
            color: #fff;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .home-search button:hover { background: var(--bumalo-accent); }
        .home-quick-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
        }
        .home-quick-tags span { font-size: 12px; color: var(--bumalo-muted); font-weight: 600; }
        .home-quick-tag {
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #dfd7cc;
            background: rgba(255, 255, 255, .82);
            color: #46423d;
            font-size: 12px;
            font-weight: 600;
        }
        .home-quick-tag:hover { border-color: var(--bumalo-accent); color: var(--bumalo-accent); background: #fff; }
        .home-hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(30, 29, 26, .09);
        }
        .home-hero-stat strong { display: block; font-size: 22px; font-weight: 800; color: var(--bumalo-ink); }
        .home-hero-stat span { font-size: 12.5px; color: var(--bumalo-muted); }

        .home-hero-visual { position: relative; padding: 10px 10px 26px 26px; }
        .home-hero-slider { position: relative; }
        .home-hero-stage {
            position: relative;
            height: 450px;
            overflow: hidden;
            border-radius: 24px;
            background: #e5e1dc;
            box-shadow: 0 28px 68px rgba(36, 28, 20, .18);
        }
        .home-hero-slide {
            position: absolute;
            inset: 0;
            margin: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity .55s ease, visibility .55s ease;
        }
        .home-hero-slide.is-active { z-index: 1; opacity: 1; visibility: visible; }
        .home-hero-photo {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .home-hero-caption {
            position: absolute;
            top: 20px;
            left: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 999px;
            background: rgba(255, 255, 255, .88);
            color: var(--bumalo-ink);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .04em;
            max-width: calc(100% - 40px);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            box-shadow: 0 8px 22px rgba(30, 29, 26, .12);
            backdrop-filter: blur(10px);
        }
        .home-hero-caption::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--bumalo-accent);
            content: '';
        }
        .home-slider-arrow {
            position: absolute;
            z-index: 2;
            top: 50%;
            display: grid;
            width: 42px;
            height: 42px;
            padding: 0;
            transform: translateY(-50%);
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 50%;
            background: rgba(255, 255, 255, .92);
            color: var(--bumalo-ink);
            box-shadow: 0 8px 22px rgba(30, 29, 26, .15);
            cursor: pointer;
            transition: color .2s ease, background .2s ease, transform .2s ease;
        }
        .home-slider-arrow:hover {
            transform: translateY(-50%) scale(1.06);
            background: var(--bumalo-ink);
            color: #fff;
        }
        .home-slider-arrow:focus-visible,
        .home-slider-dot:focus-visible {
            outline: 3px solid var(--bumalo-accent);
            outline-offset: 3px;
        }
        .home-slider-arrow svg { width: 17px; height: 17px; }
        .home-slider-prev { left: 16px; }
        .home-slider-next { right: 16px; }
        .home-slider-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-top: 15px;
        }
        .home-slider-dots { display: flex; align-items: center; gap: 7px; }
        .home-slider-dot {
            width: 8px;
            height: 8px;
            padding: 0;
            border: 0;
            border-radius: 999px;
            background: #d6cec4;
            cursor: pointer;
            transition: width .25s ease, background .25s ease;
        }
        .home-slider-dot.is-active { width: 24px; background: var(--bumalo-accent); }
        @media (prefers-reduced-motion: reduce) {
            .home-hero-slide,
            .home-slider-arrow,
            .home-slider-dot { transition: none; }
        }
        .home-benefits {
            padding: 24px 0;
            background: #fff;
            border-bottom: 1px solid var(--bumalo-border);
        }
        .home-benefit {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px 0;
        }
        .home-benefit-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 12px;
            background: var(--bumalo-paper);
            color: var(--bumalo-accent);
            display: grid;
            place-items: center;
            font-size: 17px;
        }
        .home-benefit strong { display: block; font-size: 13.5px; font-weight: 700; color: var(--bumalo-ink); }
        .home-benefit span { display: block; font-size: 12px; color: var(--bumalo-muted); }

        .home-section { padding: 72px 0; }
        .home-section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 28px;
        }
        .home-section-head h2 {
            margin: 0 0 6px;
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: -.035em;
        }
        .home-section-head p { margin: 0; color: var(--bumalo-muted); font-size: 14px; }
        .home-link-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            color: var(--bumalo-ink);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }
        .home-link-pill:hover { border-color: var(--bumalo-accent); color: var(--bumalo-accent); }

        .home-category-card {
            position: relative;
            display: block;
            height: 270px;
            border-radius: 18px;
            overflow: hidden;
            background: #ddd;
            color: #fff;
        }
        .home-category-card::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 19, 17, .06) 25%, rgba(20, 19, 17, .82) 100%);
            content: '';
        }
        .home-category-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .home-category-card:hover img { transform: scale(1.06); }
        .home-category-copy { position: absolute; z-index: 2; left: 20px; right: 20px; bottom: 20px; }
        .home-category-count {
            display: inline-block;
            padding: 4px 10px;
            margin-bottom: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .18);
            backdrop-filter: blur(8px);
            font-size: 11px;
            font-weight: 700;
        }
        .home-category-copy strong { display: block; font-size: 22px; font-weight: 800; color: #fff; }
        .home-category-copy span { font-size: 12.5px; color: rgba(255, 255, 255, .82); }

        .home-promo-banner {
            padding: 36px clamp(22px, 4vw, 44px);
            border-radius: 22px;
            background: linear-gradient(135deg, #211f1c 0%, #3a271f 100%);
            color: #fff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            box-shadow: 0 24px 55px rgba(30, 29, 26, .16);
        }
        .home-promo-banner .eyebrow { color: #f4b393; font-size: 11px; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; }
        .home-promo-banner h3 { margin: 8px 0 6px; font-size: clamp(22px, 3vw, 30px); font-weight: 800; color: #fff; }
        .home-promo-banner p { margin: 0; color: rgba(255, 255, 255, .74); font-size: 14px; max-width: 520px; }
        .home-voucher-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px 10px 18px;
            border-radius: 14px;
            border: 1px dashed rgba(244, 179, 147, .55);
            background: rgba(255, 255, 255, .07);
        }
        .home-voucher-code { font-size: 18px; font-weight: 800; letter-spacing: .08em; color: #f4b393; }
        .home-voucher-copy {
            padding: 9px 15px;
            border: 0;
            border-radius: 10px;
            background: var(--bumalo-accent);
            color: #fff;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .home-voucher-copy:hover { background: #fff; color: var(--bumalo-ink); }

        .home-story-card {
            padding: 44px;
            border-radius: 22px;
            background: var(--bumalo-paper);
            border: 1px solid var(--bumalo-border);
        }
        .home-story-card h2 { margin: 0 0 12px; font-size: clamp(24px, 3vw, 34px); font-weight: 800; letter-spacing: -.03em; }
        .home-story-card p { color: var(--bumalo-muted); font-size: 14.5px; line-height: 1.8; margin: 0; }

        @media (max-width: 991px) {
            .home-hero { padding: 42px 0 54px; }
            .home-hero-visual { padding: 12px 0 22px; margin-top: 28px; }
            .home-hero-stage { height: 340px; }
            .home-section { padding: 54px 0; }
        }
        @media (max-width: 575px) {
            .home-search { flex-direction: column; padding: 8px; }
            .home-search button { width: 100%; }
            .home-hero-stage { height: 270px; border-radius: 18px; }
            .home-hero-caption { top: 13px; left: 13px; padding: 8px 11px; font-size: 10px; }
            .home-slider-arrow { width: 36px; height: 36px; }
            .home-slider-prev { left: 11px; }
            .home-slider-next { right: 11px; }
            .home-section-head { flex-direction: column; align-items: flex-start; }
            .home-category-card { height: 215px; }
            .home-story-card { padding: 26px 20px; }
        }
    </style>

    @if (session('status'))
        <div class="container pt-4">
            <div class="shop-alert shop-success mb-0"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
        </div>
    @endif

    <section class="home-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="{{ $homeSlides->isEmpty() ? 'col-lg-12' : 'col-lg-6' }}">
                    <span class="home-eyebrow">Bumalo.ID · Pekanbaru</span>
                    <h1>Langkah nyaman, <span>gaya makin yakin.</span></h1>
                    <p class="home-hero-lead">
                        Koleksi sepatu olahraga dan harian terkurasi untuk pria, wanita, hingga anak-anak. Cek stok ukuran secara langsung dan pesan dalam hitungan menit.
                    </p>

                    <form class="home-search" method="GET" action="{{ route('products') }}" role="search">
                        <input type="search" name="q" placeholder="Cari Nike, Adidas, sepatu lari, atau ukuran..." aria-label="Cari produk" maxlength="120">
                        <button type="submit"><i class="fa fa-search mr-1" aria-hidden="true"></i> Cari Sepatu</button>
                    </form>

                    @if ($brands->isNotEmpty())
                        <div class="home-quick-tags">
                            <span>Populer:</span>
                            @foreach ($brands->take(4) as $brandTag)
                                <a class="home-quick-tag" href="{{ route('products', ['brand' => $brandTag]) }}">{{ $brandTag }}</a>
                            @endforeach
                        </div>
                    @endif

                    <div class="home-hero-stats">
                        <div class="home-hero-stat">
                            <strong>{{ number_format($productCount) }}+</strong>
                            <span>Model Sepatu Aktif</span>
                        </div>
                        <div class="home-hero-stat">
                            <strong>Real-Time</strong>
                            <span>Stok Per Ukuran</span>
                        </div>
                        <div class="home-hero-stat">
                            <strong>Gratis</strong>
                            <span>Ambil di Toko Pekanbaru</span>
                        </div>
                    </div>
                </div>

                @if ($homeSlides->isNotEmpty())
                    <div class="col-lg-6">
                        <div class="home-hero-visual">
                            <div class="home-hero-slider" data-home-slider role="region" aria-roledescription="carousel" aria-label="Produk pilihan Bumalo">
                                <div class="home-hero-stage" aria-live="off">
                                    @foreach ($homeSlides as $slideIndex => $homeSlide)
                                        <figure class="home-hero-slide {{ $slideIndex === 0 ? 'is-active' : '' }}" data-home-slide aria-roledescription="slide" aria-label="{{ $homeSlide->product->name }}" aria-hidden="{{ $slideIndex === 0 ? 'false' : 'true' }}">
                                            <img class="home-hero-photo" src="{{ $homeSlide->product->imageUrl() }}" alt="{{ $homeSlide->product->name }}" @if ($slideIndex === 0) fetchpriority="high" @else loading="lazy" @endif>
                                            <figcaption class="home-hero-caption">{{ $homeSlide->product->name }}</figcaption>
                                        </figure>
                                    @endforeach

                                    @if ($homeSlides->count() > 1)
                                        <button type="button" class="home-slider-arrow home-slider-prev" data-slider-prev aria-label="Produk sebelumnya" title="Produk sebelumnya">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m15 18-6-6 6-6"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="home-slider-arrow home-slider-next" data-slider-next aria-label="Produk berikutnya" title="Produk berikutnya">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m9 18 6-6-6-6"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                @if ($homeSlides->count() > 1)
                                    <div class="home-slider-controls">
                                        <div class="home-slider-dots" role="group" aria-label="Pilih produk unggulan">
                                            @foreach ($homeSlides as $slideIndex => $homeSlide)
                                                <button type="button"
                                                    class="home-slider-dot {{ $slideIndex === 0 ? 'is-active' : '' }}"
                                                    data-slider-to="{{ $slideIndex }}"
                                                    aria-label="Tampilkan {{ $homeSlide->product->name }}"
                                                    aria-pressed="{{ $slideIndex === 0 ? 'true' : 'false' }}"></button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="home-benefits" aria-label="Keunggulan Bumalo">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="home-benefit">
                        <div class="home-benefit-icon"><i class="fa fa-check-circle" aria-hidden="true"></i></div>
                        <div>
                            <strong>Kualitas Terkurasi</strong>
                            <span>Dipilih langsung untuk lari, gym, dan aktivitas harian.</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="home-benefit">
                        <div class="home-benefit-icon"><i class="fa fa-truck" aria-hidden="true"></i></div>
                        <div>
                            <strong>Opsi Kirim Fleksibel</strong>
                            <span>Ambil di toko, kurir lokal Pekanbaru, atau ekspedisi.</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="home-benefit">
                        <div class="home-benefit-icon"><i class="fa fa-comments-o" aria-hidden="true"></i></div>
                        <div>
                            <strong>Konsultasi Ukuran Mudah</strong>
                            <span>Tim lokal siap membantu pilih ukuran paling pas.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-section-head">
                <div>
                    <span class="home-eyebrow">Jelajahi Kategori</span>
                    <h2>Pilih sesuai aktivitasmu</h2>
                    <p>Temukan koleksi terbaik berdasarkan kategori pengguna.</p>
                </div>
                <a class="home-link-pill" href="{{ route('products') }}">Semua Koleksi <i class="fa fa-arrow-right"></i></a>
            </div>

            <div class="row">
                @php
                    $categories = [
                        ['name' => 'Pria', 'subtitle' => 'Lari, gym & kasual', 'image' => 'assets/images/men-01.jpg'],
                        ['name' => 'Wanita', 'subtitle' => 'Ringan & stylish', 'image' => 'assets/images/women-01.jpg'],
                        ['name' => 'Anak-anak', 'subtitle' => 'Nyaman untuk si aktif', 'image' => 'assets/images/kid-01.jpg'],
                        ['name' => 'Unisex', 'subtitle' => 'Cocok untuk semua gaya', 'image' => 'assets/images/men-03.jpg'],
                    ];
                @endphp
                @foreach ($categories as $cat)
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <a class="home-category-card" href="{{ route('products', ['category' => $cat['name']]) }}">
                            <img src="{{ asset($cat['image']) }}" alt="Koleksi sepatu {{ $cat['name'] }}" loading="lazy">
                            <div class="home-category-copy">
                                <span class="home-category-count">{{ $categoryCounts[$cat['name']] ?? 0 }} produk</span>
                                <strong>{{ $cat['name'] }}</strong>
                                <span>{{ $cat['subtitle'] }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($activeVoucher)
        <section class="pb-4">
            <div class="container">
                <div class="home-promo-banner">
                    <div>
                        <span class="eyebrow">Voucher Spesial Bumalo</span>
                        <h3>{{ $activeVoucher->name }}</h3>
                        <p>
                            Gunakan kode di keranjang atau checkout untuk hemat lebih banyak.
                            @if ((float) $activeVoucher->min_purchase > 0)
                                Minimal belanja Rp {{ number_format((float) $activeVoucher->min_purchase, 0, ',', '.') }}.
                            @endif
                        </p>
                    </div>
                    <div class="home-voucher-box">
                        <span class="home-voucher-code" id="promo-voucher-code">{{ $activeVoucher->code }}</span>
                        <button type="button" class="home-voucher-copy" data-copy-code="{{ $activeVoucher->code }}">
                            <i class="fa fa-copy mr-1"></i> Salin Kode
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="home-section" style="background: #fff;">
        <div class="container">
            <div class="home-section-head">
                <div>
                    <span class="home-eyebrow">Pilihan Terbaru</span>
                    <h2>Koleksi unggulan Bumalo</h2>
                    <p>{{ number_format($productCount) }} produk siap menemani langkahmu hari ini.</p>
                </div>
                <a class="home-link-pill" href="{{ route('products') }}">Lihat Semua <i class="fa fa-arrow-right"></i></a>
            </div>

            @if ($featuredProducts->isNotEmpty())
                <div class="row">
                    @foreach ($featuredProducts as $product)
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            @include('bumalo.partials.product-card', ['product' => $product, 'wishlistedIds' => $wishlistedIds])
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-5 text-center border rounded" style="border-style: dashed !important; background: var(--bumalo-cream);">
                    <h3 class="h5 font-weight-bold">Koleksi terbaru sedang disiapkan</h3>
                    <p class="text-muted mb-3">Katalog Bumalo.ID akan segera hadir dengan pilihan sepatu terbaru.</p>
                    <a href="{{ route('contact') }}" class="home-link-pill">Hubungi Tim Bumalo <i class="fa fa-arrow-right"></i></a>
                </div>
            @endif
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-story-card">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <span class="home-eyebrow">Cerita Bumalo.ID</span>
                        <h2>Dari Pekanbaru, untuk setiap langkah yang penuh percaya diri.</h2>
                        <p>
                            Kami percaya sepatu yang tepat membuat aktivitas terasa lebih ringan dan menyenangkan. Baik untuk lari pagi, sesi gym, sekolah, maupun jalan santai, Bumalo.ID hadir dengan layanan ramah dan pilihan ukuran yang transparan.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-right">
                        <a href="{{ route('about') }}" class="nav-pill-btn primary" style="height: 48px; padding: 0 22px;">
                            Kenali Bumalo.ID <i class="fa fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const slider = document.querySelector('[data-home-slider]');
            if (!slider) return;

            const slides = Array.from(slider.querySelectorAll('[data-home-slide]'));
            const dots = Array.from(slider.querySelectorAll('[data-slider-to]'));
            let activeIndex = 0;

            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeIndex;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));
                });

                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === activeIndex;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-pressed', String(isActive));
                });

            };

            if (slides.length > 1) {
                slider.querySelector('[data-slider-prev]')?.addEventListener('click', () => {
                    showSlide(activeIndex - 1);
                });
                slider.querySelector('[data-slider-next]')?.addEventListener('click', () => {
                    showSlide(activeIndex + 1);
                });
                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        showSlide(Number(dot.dataset.sliderTo));
                    });
                });

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    window.setInterval(() => showSlide(activeIndex + 1), 5200);
                }
            }
        })();

        document.querySelectorAll('[data-copy-code]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const code = btn.dataset.copyCode;
                try {
                    await navigator.clipboard.writeText(code);
                    window.showBumaloToast(`Kode voucher ${code} berhasil disalin!`);
                } catch {
                    window.showBumaloToast(`Gunakan kode ${code} di halaman keranjang.`);
                }
            });
        });
    </script>
@endpush
