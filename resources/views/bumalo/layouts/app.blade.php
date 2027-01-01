<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Temukan sepatu olahraga original dan pilihan untuk setiap langkah di Bumalo.id. Koleksi pria, wanita, dan anak dengan ukuran dan stok real-time.')">
    <meta name="author" content="Bumalo.id">

    <title>@yield('title', 'Bumalo.id | Sepatu Nyaman untuk Setiap Langkah')</title>

    <link rel="preload" href="{{ asset('assets/fonts/anton.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/font-awesome.css') }}">

    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--bumalo-cream);
            color: var(--bumalo-ink);
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; transition: color .2s ease, background-color .2s ease, border-color .2s ease, transform .2s ease; }
        a:hover { text-decoration: none; }

        /* Announcement Bar */
        .promo-bar {
            background: var(--bumalo-ink);
            color: rgba(255, 255, 255, .92);
            font-size: 12px;
            padding: 8px 16px;
            text-align: center;
            letter-spacing: .01em;
        }
        .promo-bar strong { color: #f4b393; font-weight: 700; }
        .promo-bar a { color: #fff; text-decoration: underline; text-underline-offset: 3px; margin-left: 6px; font-weight: 600; }

        /* Store navigation */
        .bumalo-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(16px) saturate(160%);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            border-bottom: 1px solid rgba(232, 225, 216, .85);
            transition: box-shadow .25s ease;
        }
        .bumalo-header.is-scrolled { box-shadow: 0 10px 30px rgba(30, 29, 26, .06); }
        .bumalo-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 74px;
        }
        .bumalo-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .bumalo-logo img { width: 145px; height: auto; display: block; }
        .bumalo-nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .bumalo-nav-links > li { position: relative; }
        .bumalo-nav-links > li > a {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 9px 13px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            color: #3c3a35;
            white-space: nowrap;
        }
        .bumalo-nav-links > li > a:hover,
        .bumalo-nav-links > li > a.active {
            color: var(--bumalo-accent);
            background: var(--bumalo-accent-soft);
        }
        .bumalo-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            min-width: 190px;
            padding: 8px;
            background: #fff;
            border: 1px solid var(--bumalo-border);
            border-radius: 14px;
            box-shadow: 0 18px 42px rgba(30, 29, 26, .12);
            list-style: none;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            transition: all .2s ease;
            z-index: 50;
        }
        .bumalo-has-dropdown:hover .bumalo-dropdown,
        .bumalo-has-dropdown:focus-within .bumalo-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .bumalo-dropdown li a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            color: var(--bumalo-ink);
        }
        .bumalo-dropdown li a:hover { background: var(--bumalo-paper); color: var(--bumalo-accent); }

        .bumalo-nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .nav-icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            color: var(--bumalo-ink);
            font-size: 15px;
            cursor: pointer;
        }
        .nav-button-icon {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
        }
        .nav-icon-btn:hover,
        .nav-icon-btn.active {
            border-color: var(--bumalo-accent);
            color: var(--bumalo-accent);
            background: var(--bumalo-accent-soft);
        }
        .nav-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--bumalo-accent);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: grid;
            place-items: center;
            border: 2px solid #fff;
        }
        .nav-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 15px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            color: var(--bumalo-ink);
            cursor: pointer;
            white-space: nowrap;
        }
        .nav-pill-btn:hover { border-color: var(--bumalo-ink); }
        .nav-pill-btn.primary {
            background: var(--bumalo-ink);
            border-color: var(--bumalo-ink);
            color: #fff;
        }
        .nav-pill-btn.primary:hover {
            background: var(--bumalo-accent);
            border-color: var(--bumalo-accent);
            color: #fff;
        }
        .account-menu-wrap { position: relative; }
        .account-menu-wrap .bumalo-dropdown { left: auto; right: 0; min-width: 220px; }
        .account-avatar {
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: var(--bumalo-accent-soft);
            color: var(--bumalo-accent);
            font-size: 11px;
            font-weight: 700;
            display: grid;
            place-items: center;
        }
        .account-logout-btn {
            width: 100%;
            text-align: left;
            padding: 9px 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: var(--bumalo-danger);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .account-logout-btn:hover { background: #fff0ee; }

        /* Mobile Nav */
        .mobile-menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            color: var(--bumalo-ink);
            font-size: 17px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .mobile-drawer {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1200;
        }
        .mobile-drawer.is-open { display: block; }
        .mobile-drawer-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(20, 19, 17, .52);
            backdrop-filter: blur(4px);
            border: 0;
        }
        .mobile-drawer-panel {
            position: relative;
            z-index: 1;
            width: min(320px, 86vw);
            height: 100%;
            background: #fff;
            padding: 22px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
            box-shadow: 16px 0 40px rgba(0, 0, 0, .18);
        }
        .mobile-drawer-head { display: flex; align-items: center; justify-content: space-between; }
        .mobile-drawer-close {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            font-size: 18px;
            cursor: pointer;
        }
        .mobile-nav-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 4px; }
        .mobile-nav-list a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--bumalo-ink);
        }
        .mobile-nav-list a.active, .mobile-nav-list a:hover { background: var(--bumalo-accent-soft); color: var(--bumalo-accent); }

        @media (max-width: 991px) {
            .bumalo-nav-links { display: none; }
            .mobile-menu-toggle { display: inline-flex; }
            .nav-pill-btn .hide-mobile { display: none; }
            .bumalo-logo img { width: 126px; }
        }
        @media (max-width: 640px) {
            .comparison-nav-btn { display: none; }
        }

        /* Shared Shop Page Styles */
        .shop-page { min-height: 70vh; padding: 48px 0 84px; background: var(--bumalo-cream); color: var(--bumalo-ink); }
        .shop-page-heading { margin-bottom: 28px; }
        .shop-page-heading .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--bumalo-accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }
        .shop-page-heading .eyebrow::before { width: 20px; height: 1.5px; background: currentColor; content: ''; }
        .shop-page-heading h1 { margin: 8px 0; font-size: clamp(28px, 3.6vw, 42px); font-weight: 800; letter-spacing: -.035em; line-height: 1.12; }
        .shop-page-heading p { margin: 0; color: var(--bumalo-muted); font-size: 14px; }
        .shop-alert {
            margin-bottom: 20px;
            padding: 14px 18px;
            border: 1px solid #f0c7c0;
            border-radius: 12px;
            background: #fff2ef;
            color: #9b3528;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .shop-success { border-color: #bfe2cd; background: #effaf3; color: #1e623d; }
        .shop-primary-button, .shop-secondary-button {
            display: inline-flex;
            width: 100%;
            min-height: 46px;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border: 0;
            border-radius: 11px;
            background: var(--bumalo-ink);
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
        }
        .shop-primary-button:hover { background: var(--bumalo-accent); color: #fff; }
        .shop-primary-button.disabled { pointer-events: none; opacity: .48; }
        .shop-secondary-button {
            margin-top: 10px;
            border: 1px solid var(--bumalo-border);
            background: #fff;
            color: var(--bumalo-ink);
        }
        .shop-secondary-button:hover { border-color: var(--bumalo-ink); background: var(--bumalo-paper); color: var(--bumalo-ink); }

        /* Product Card System */
        .bumalo-card {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--bumalo-border);
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .bumalo-card:hover {
            transform: translateY(-5px);
            border-color: #d6cbc0;
            box-shadow: 0 20px 44px rgba(30, 29, 26, .09);
        }
        .bumalo-card-media {
            position: relative;
            aspect-ratio: 1 / 0.94;
            overflow: hidden;
            background: #f1eee9;
        }
        .bumalo-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }
        .bumalo-card:hover .bumalo-card-media img { transform: scale(1.05); }
        .bumalo-card-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            z-index: 2;
        }
        .bumalo-badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .02em;
            background: rgba(255, 255, 255, .94);
            color: var(--bumalo-ink);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }
        .bumalo-badge.low { background: #fff5e5; color: #9c5b0c; }
        .bumalo-badge.out { background: #fdecec; color: #a32c20; }
        .bumalo-wishlist-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .8);
            background: rgba(255, 255, 255, .92);
            color: #6b655e;
            display: grid;
            place-items: center;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .09);
            transition: transform .2s ease, color .2s ease, background .2s ease;
        }
        .bumalo-wishlist-btn:hover { transform: scale(1.08); color: #d63c3c; }
        .bumalo-wishlist-btn.is-active { background: #fff0f0; color: #d63c3c; border-color: #f8c6c6; }
        .bumalo-card-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .bumalo-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }
        .bumalo-card-brand {
            color: var(--bumalo-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .bumalo-card-rating {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            font-weight: 700;
            color: #46423d;
        }
        .bumalo-card-rating i { color: #e29524; }
        .bumalo-card-title {
            margin: 0 0 10px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.4;
            color: var(--bumalo-ink);
        }
        .bumalo-card-title a { color: inherit; }
        .bumalo-card-title a:hover { color: var(--bumalo-accent); }
        .bumalo-card-sizes {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 14px;
        }
        .bumalo-size-chip {
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--bumalo-paper);
            color: #5a554f;
            font-size: 11px;
            font-weight: 600;
        }
        .bumalo-card-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f1ece6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .bumalo-card-price {
            color: var(--bumalo-accent);
            font-size: 16px;
            font-weight: 800;
        }
        .bumalo-card-original-price {
            display: block;
            color: var(--bumalo-muted);
            font-size: 11px;
            font-weight: 500;
            text-decoration: line-through;
        }
        .bumalo-card-discount {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 6px;
            border-radius: 5px;
            background: #fff0ec;
            color: #b9432b;
            font-size: 10px;
            font-weight: 800;
        }
        .bumalo-card-cta {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            color: var(--bumalo-ink);
        }
        .bumalo-card:hover .bumalo-card-cta { color: var(--bumalo-accent); }
        .bumalo-card-compare {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            min-height: 36px;
            margin-top: 12px;
            border: 1px solid var(--bumalo-border);
            border-radius: 9px;
            background: #fff;
            color: var(--bumalo-ink);
            font: inherit;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .bumalo-card-compare:hover:not(:disabled) {
            border-color: var(--bumalo-accent);
            color: var(--bumalo-accent);
        }
        .bumalo-card-compare:disabled { color: var(--bumalo-muted); cursor: not-allowed; }

        /* Pagination Override */
        .pagination .page-link {
            border-color: var(--bumalo-border);
            color: var(--bumalo-ink);
            border-radius: 9px;
            margin: 0 3px;
            font-size: 13px;
            font-weight: 600;
        }
        .pagination .page-item.active .page-link {
            background: var(--bumalo-ink);
            border-color: var(--bumalo-ink);
            color: #fff;
        }

        /* Toast Notification */
        .bumalo-toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1500;
            min-width: 260px;
            max-width: 360px;
            padding: 13px 16px;
            border-radius: 12px;
            background: var(--bumalo-ink);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .2);
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0;
            transform: translateY(14px);
            pointer-events: none;
            transition: opacity .25s ease, transform .25s ease;
        }
        .bumalo-toast.is-visible { opacity: 1; transform: translateY(0); pointer-events: auto; }
        .bumalo-toast i { color: #f4b393; }

        /* Modern Footer */
        .bumalo-footer {
            background: #181715;
            color: rgba(255, 255, 255, .75);
            padding: 64px 0 32px;
            margin-top: 0;
        }
        .bumalo-footer h4 {
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 16px;
            letter-spacing: .02em;
        }
        .bumalo-footer ul { list-style: none; padding: 0; margin: 0; display: grid; gap: 10px; }
        .bumalo-footer ul li a { color: rgba(255, 255, 255, .68); font-size: 13.5px; }
        .bumalo-footer ul li a:hover { color: #fff; }
        .bumalo-footer-newsletter {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        .bumalo-footer-newsletter input {
            flex: 1;
            min-width: 0;
            height: 42px;
            padding: 0 13px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .07);
            color: #fff;
            font-size: 13px;
        }
        .bumalo-footer-newsletter input::placeholder { color: rgba(255, 255, 255, .45); }
        .bumalo-footer-newsletter button {
            height: 42px;
            padding: 0 16px;
            border: 0;
            border-radius: 10px;
            background: var(--bumalo-accent);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .bumalo-footer-newsletter button:hover { background: var(--bumalo-accent-dark); }
        .bumalo-footer-bottom {
            margin-top: 42px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, .52);
        }
        .bumalo-social-links { display: flex; gap: 10px; }
        .bumalo-social-links a {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 15px;
        }
        .bumalo-social-links a:hover { background: var(--bumalo-accent); }

        @media print {
            .promo-bar, .bumalo-header, .bumalo-footer, .no-print { display: none !important; }
            .shop-page { padding: 0 !important; background: #fff !important; }
        }
    </style>
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/studio.css') }}">
</head>

<body>
    <div class="promo-bar">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
            <path d="M3 10v11h18V10M2 9l2-6h16l2 6a3.3 3.3 0 0 1-6.7 0 3.3 3.3 0 0 1-6.6 0A3.3 3.3 0 0 1 2 9ZM9 21v-6h6v6"/>
        </svg>
        Gratis ambil di toko Pekanbaru
        <a href="{{ route('promo') }}">Lihat Promo</a>
    </div>

    <header class="bumalo-header" id="bumalo-header">
        <div class="container">
            <div class="bumalo-nav-inner">
                <a href="{{ route('home') }}" class="bumalo-logo">
                    <span class="wordmark" aria-label="Bumalo.id">Bumalo<i>.id</i></span>
                </a>

                <ul class="bumalo-nav-links">
                    <li class="bumalo-has-dropdown">
                        <a href="{{ route('products') }}" class="{{ request()->routeIs('products*') ? 'active' : '' }}">
                            Katalog <i class="fa fa-angle-down" aria-hidden="true"></i>
                        </a>
                        <ul class="bumalo-dropdown">
                            <li><a href="{{ route('products') }}">Semua Produk</a></li>
                            @foreach($storeCategories as $sectionName)
                                <li><a href="{{ route('products',['category'=>$sectionName]) }}">{{ $sectionName }}</a></li>
                            @endforeach
                            <li><a href="{{ route('products',['sort'=>'bestseller']) }}">Terlaris</a></li>
                            <li><a href="{{ route('products',['flash'=>1]) }}">Flash Sale</a></li>
                            <li><a href="{{ route('comparison.index') }}">Bandingkan Produk</a></li>
                        </ul>
                    </li>
                    @foreach(['Pria', 'Wanita', 'Anak-anak'] as $sectionName)
                        @if ($storeCategories->contains($sectionName))
                            <li><a href="{{ route('products', ['category' => $sectionName]) }}">{{ $sectionName === 'Anak-anak' ? 'Anak' : $sectionName }}</a></li>
                        @endif
                    @endforeach
                    <li><a href="{{ route('home') }}#brand">Brand</a></li>
                    <li><a class="sale-link" href="{{ route('promo') }}">Promo</a></li>
                </ul>

                <div class="bumalo-nav-actions">
                    <form class="nav-search" action="{{ route('products') }}" role="search">
                        <button type="submit" aria-label="Cari produk">
                            <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/>
                            </svg>
                        </button>
                        <input type="search" name="q" maxlength="120" placeholder="Cari sepatu" aria-label="Cari sepatu">
                    </form>
                    <a href="{{ route('products') }}" onclick="event.preventDefault();document.getElementById('finder').showModal()" class="nav-icon-btn mobile-search" aria-label="Cari produk" title="Cari produk">
                        <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 4 4"></path>
                        </svg>
                    </a>

                    <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="nav-icon-btn {{ request()->routeIs('wishlist.*') ? 'active' : '' }}" aria-label="Favorit saya" title="Favorit saya">
                        <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"></path>
                        </svg>
                        <span class="nav-badge {{ ($wishlistCount ?? 0) > 0 ? '' : 'd-none' }}" data-wishlist-badge>{{ $wishlistCount ?? 0 }}</span>
                    </a>

                    @php($comparisonIds = session('comparison_product_ids', []))
                    @php($comparisonCount = is_array($comparisonIds) ? count($comparisonIds) : 0)
                    @if ($comparisonCount > 0)
                        <a href="{{ route('comparison.index') }}" class="nav-icon-btn comparison-nav-btn {{ request()->routeIs('comparison.*') ? 'active' : '' }}" aria-label="Bandingkan produk" title="Bandingkan produk">
                            <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="8" height="16" rx="1.5"></rect>
                                <rect x="13" y="4" width="8" height="16" rx="1.5"></rect>
                                <path d="M5.5 9h3M5.5 13h3M15.5 9h3M15.5 13h3"></path>
                            </svg>
                            <span class="nav-badge">{{ $comparisonCount }}</span>
                        </a>
                    @endif

                    @php($storeCart = session('cart', []))
                    @php($cartCount = is_array($storeCart) ? array_sum(array_map(fn ($sizes) => is_array($sizes) ? array_sum(array_map('intval', $sizes)) : 0, $storeCart)) : 0)
                    <a href="{{ route('cart.index') }}" class="nav-icon-btn {{ request()->routeIs('cart.*') ? 'active' : '' }}" aria-label="Keranjang belanja" title="Keranjang belanja">
                        <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 8h14l1 13H4L5 8Z"></path>
                            <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                        </svg>
                        @if ($cartCount > 0)
                            <span class="nav-badge">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-pill-btn primary">
                                <i class="fa fa-sliders" aria-hidden="true"></i> <span class="hide-mobile">Admin</span>
                            </a>
                        @endif

                        <div class="account-menu-wrap bumalo-has-dropdown">
                            <button type="button" class="nav-pill-btn" aria-haspopup="true">
                                <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="hide-mobile">{{ Str::limit(auth()->user()->name, 14) }}</span>
                                <i class="fa fa-angle-down" aria-hidden="true"></i>
                            </button>
                            <ul class="bumalo-dropdown">
                                @if (auth()->user()->role === 'customer')
                                    <li><a href="{{ route('account') }}">Notifikasi & Alamat</a></li>
                                    <li><a href="{{ route('profile.edit') }}"><span><i class="fa fa-user-o mr-2"></i>Profil & Alamat</span></a></li>
                                    <li><a href="{{ route('orders.index') }}"><span><i class="fa fa-list-alt mr-2"></i>Pesanan Saya</span></a></li>
                                    <li><a href="{{ route('wishlist.index') }}"><span><i class="fa fa-heart-o mr-2"></i>Favorit Saya</span></a></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="account-logout-btn"><i class="fa fa-sign-out mr-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-icon-btn" title="Masuk" aria-label="Masuk">
                            <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M5 21a7 7 0 0 1 14 0"></path>
                            </svg>
                        </a>
                    @endauth

                    <button type="button" class="mobile-menu-toggle" data-mobile-open aria-label="Buka menu">
                        <i class="fa fa-bars" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer -->
    <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
        <button type="button" class="mobile-drawer-backdrop" data-mobile-close aria-label="Tutup menu"></button>
        <div class="mobile-drawer-panel">
            <div class="mobile-drawer-head">
                <a href="{{ route('home') }}" class="bumalo-logo">
                    <span class="wordmark" aria-label="Bumalo.id">Bumalo<i>.id</i></span>
                </a>
                <button type="button" class="mobile-drawer-close" data-mobile-close aria-label="Tutup menu">&times;</button>
            </div>
            <ul class="mobile-nav-list">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('products') }}" class="{{ request()->routeIs('products*') ? 'active' : '' }}">Semua Produk</a></li>
                @foreach($storeCategories as $sectionName)
                    <li><a href="{{ route('products',['category'=>$sectionName]) }}">{{ $sectionName }}</a></li>
                @endforeach
                <li><a href="{{ route('products',['sort'=>'bestseller']) }}">Terlaris</a></li>
                <li><a href="{{ route('products',['flash'=>1]) }}">Flash Sale</a></li>
                <li><a href="{{ route('comparison.index') }}" class="{{ request()->routeIs('comparison.*') ? 'active' : '' }}">Bandingkan Produk ({{ $comparisonCount }})</a></li>
                <li><a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">Keranjang ({{ $cartCount }})</a></li>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @endif
                    <li><a href="{{ route('wishlist.index') }}" class="{{ request()->routeIs('wishlist.*') ? 'active' : '' }}">Favorit Saya</a></li>
                    @if (auth()->user()->role === 'customer')
                        <li><a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a></li>
                        <li><a href="{{ route('account') }}">Notifikasi & Alamat</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil & Alamat</a></li>
                    @endif
                @endauth
                <li><a href="{{ route('promo') }}">Promo</a></li>
                    <li><a href="{{ route('help') }}">Bantuan</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Bumalo</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
                @auth
                    <li><form method="post" action="{{ route('logout') }}">@csrf<button class="account-logout-btn">Keluar</button></form></li>
                @endauth
            </ul>
        </div>
    </div>

    <dialog id="finder"><form action="{{ route('products') }}"><input type="search" name="q" autofocus placeholder="Cari sepatu atau merek" required maxlength="120"><button>Cari</button><button type="button" onclick="this.closest('dialog').close()" aria-label="Tutup">×</button></form></dialog>
    @yield('content')

    <footer class="bumalo-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <span class="wordmark">Bumalo<i>.id</i></span>
                    <p style="font-size: 13.5px; line-height: 1.75; max-width: 320px; margin-bottom: 16px;">
                        Butik sepatu olahraga dan gaya hidup di Pekanbaru. Setiap pasang dipilih untuk kenyamanan, daya tahan, dan tampilan yang yakin di setiap langkah.
                    </p>
                    <p style="font-size: 13px; color: rgba(255,255,255,.85); margin-bottom: 6px;">
                        <i class="fa fa-map-marker mr-2" style="color: var(--bumalo-accent);"></i> Jl. Durian, Pekanbaru, Riau
                    </p>
                    <p style="font-size: 13px; color: rgba(255,255,255,.85); margin-bottom: 0;">
                        <i class="fa fa-envelope-o mr-2" style="color: var(--bumalo-accent);"></i> bumaloid@gmail.com
                    </p>
                </div>
                <div class="col-lg-2 col-6 mb-4 mb-lg-0">
                    <h4>Kategori</h4>
                    <ul>
                        @foreach($storeCategories as $sectionName)
                            <li><a href="{{ route('products',['category'=>$sectionName]) }}">{{ $sectionName }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-2 col-6 mb-4 mb-lg-0">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="{{ route('help') }}">Bantuan</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Hubungi Tim</a></li>
                        <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
                        @auth
                            @if (auth()->user()->role === 'customer')
                                <li><a href="{{ route('orders.index') }}">Lacak Pesanan</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('register') }}">Daftar Member</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h4>Dapatkan Info Promo & Rilis Baru</h4>
                    <p style="font-size: 13px; line-height: 1.6; margin-bottom: 0;">
                        Daftar newsletter untuk info stok terbaru dan kode voucher spesial pelanggan Bumalo.id.
                    </p>
                    <form class="bumalo-footer-newsletter" method="POST" action="{{ route('newsletter.store') }}">
                        @csrf
                        <input type="email" name="email" placeholder="Masukkan email kamu..." aria-label="Email newsletter" required>
                        <button type="submit">Daftar</button>
                    </form>
                </div>
            </div>

            <div class="bumalo-footer-bottom">
                <span>&copy; {{ date('Y') }} Bumalo.id · Sepatu nyaman untuk setiap langkah.</span>
                <div class="bumalo-social-links">
                    <a href="https://www.instagram.com/bumalo.id/" target="_blank" rel="noopener" aria-label="Instagram Bumalo.id"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <div class="bumalo-toast" id="bumalo-toast" role="status" aria-live="polite">
        <i class="fa fa-check-circle" aria-hidden="true"></i>
        <span data-toast-text></span>
    </div>

    <script src="{{ asset('assets/js/jquery-2.1.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script>
        (() => {
            const header = document.getElementById('bumalo-header');
            window.addEventListener('scroll', () => {
                header?.classList.toggle('is-scrolled', window.scrollY > 12);
            }, { passive: true });

            const drawer = document.getElementById('mobile-drawer');
            const openBtn = document.querySelector('[data-mobile-open]');
            const closeBtns = document.querySelectorAll('[data-mobile-close]');

            const setDrawer = (open) => {
                if (!drawer) return;
                drawer.classList.toggle('is-open', open);
                drawer.setAttribute('aria-hidden', String(!open));
                document.body.style.overflow = open ? 'hidden' : '';
            };

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
                    setDrawer(false);
                    openBtn.focus();
                }
            });
            openBtn?.addEventListener('click', () => setDrawer(true));
            closeBtns.forEach((btn) => btn.addEventListener('click', () => setDrawer(false)));

            const toast = document.getElementById('bumalo-toast');
            const toastText = toast?.querySelector('[data-toast-text]');
            let toastTimer = null;

            window.showBumaloToast = (message) => {
                if (!toast || !toastText) return;
                toastText.textContent = message;
                toast.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2800);
            };

            document.addEventListener('click', async (event) => {
                const button = event.target.closest('[data-wishlist-toggle]');
                if (!button) return;

                event.preventDefault();
                event.stopPropagation();

                const url = button.dataset.wishlistUrl;
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                if (!url || !token) return;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (response.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }

                    if (!response.ok) return;
                    const data = await response.json();

                    button.classList.toggle('is-active', data.wishlisted);
                    const icon = button.querySelector('i');
                    if (icon) {
                        icon.className = data.wishlisted ? 'fa fa-heart' : 'fa fa-heart-o';
                    }

                    const badge = document.querySelector('[data-wishlist-badge]');
                    if (badge) {
                        badge.textContent = String(data.count);
                        badge.classList.toggle('d-none', data.count < 1);
                    }

                    if (button.dataset.wishlistRemoveCard === 'true' && !data.wishlisted) {
                        button.closest('[data-wishlist-card]')?.remove();
                    }

                    window.showBumaloToast(data.message);
                } catch (e) {
                    console.error(e);
                }
            });
        })();
    </script>
    @include('bumalo.partials.shopping-tools')
    @stack('scripts')
</body>

</html>
