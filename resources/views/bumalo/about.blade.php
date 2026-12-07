@extends('bumalo.layouts.app')

@section('title', 'Tentang Kami | Bumalo.ID')
@section('meta_description', 'Kenali Bumalo.ID, toko sepatu olahraga dan gaya hidup di Pekanbaru yang mengutamakan kenyamanan, transparansi stok, dan layanan hangat.')

@section('content')
    <style>
        .about-hero { padding: 54px 0 46px; background: var(--bumalo-paper); border-bottom: 1px solid var(--bumalo-border); }
        .about-story-img { width: 100%; height: 410px; object-fit: cover; border-radius: 20px; box-shadow: 0 22px 54px rgba(30, 29, 26, .14); }
        .about-quote {
            margin: 22px 0; padding: 18px 20px; border-left: 3px solid var(--bumalo-accent);
            border-radius: 0 12px 12px 0; background: var(--bumalo-paper); font-style: italic; color: #3a3630; font-size: 14.5px;
        }
        .about-value-card {
            height: 100%; padding: 26px; border: 1px solid var(--bumalo-border); border-radius: 18px; background: #fff;
        }
        .about-value-icon {
            width: 46px; height: 46px; border-radius: 13px; background: var(--bumalo-accent-soft);
            color: var(--bumalo-accent); display: grid; place-items: center; font-size: 19px; margin-bottom: 16px;
        }
    </style>

    <section class="about-hero">
        <div class="container">
            <div class="shop-page-heading mb-0">
                <span class="eyebrow">Tentang Bumalo.ID</span>
                <h1>Teman langkahmu di setiap aktivitas.</h1>
                <p>Berawal dari Pekanbaru, kami menghadirkan sepatu olahraga dan harian yang nyaman, rapi, dan mudah diakses oleh semua kalangan.</p>
            </div>
        </div>
    </section>

    <section class="shop-page" style="background: #fff;">
        <div class="container">
            <div class="row align-items-center mb-5 pb-4">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ asset('assets/images/about-left-image.jpg') }}" alt="Toko Sepatu Bumalo.ID Pekanbaru" class="about-story-img">
                </div>
                <div class="col-lg-6 pl-lg-5">
                    <span class="eyebrow" style="color: var(--bumalo-accent); font-size: 11px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase;">Cerita Kami</span>
                    <h2 class="h2 font-weight-bold mt-2 mb-3">Mengapa memilih Bumalo.ID?</h2>
                    <p class="text-muted" style="font-size: 14.5px; line-height: 1.8;">
                        Bumalo.ID lahir dari kebutuhan sederhana: mencari sepatu yang nyaman dipakai seharian tanpa harus bingung menebak ketersediaan ukuran. Dari pelari pemula, pehobi gym, hingga keluarga yang mencari sepatu anak berkualitas, kami memilih setiap produk secara cermat.
                    </p>
                    <div class="about-quote">
                        “Sepatu yang pas bukan hanya melengkapi penampilan, tetapi juga menjaga setiap langkah tetap ringan dan percaya diri.”
                    </div>
                    <p class="text-muted mb-4" style="font-size: 14.5px; line-height: 1.8;">
                        Berlokasi di Jl. Durian, Pekanbaru, kamu dapat memesan langsung melalui website lalu mengambil di toko secara gratis, atau memilih layanan kurir lokal dan ekspedisi ke seluruh Indonesia.
                    </p>
                    <a href="{{ route('products') }}" class="nav-pill-btn primary" style="height: 46px; padding: 0 22px;">
                        Jelajahi Katalog Sepatu <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="shop-page-heading text-center mb-4">
                <span class="eyebrow justify-content-center">Komitmen Layanan</span>
                <h2 class="h3 font-weight-bold">Tiga pilar pengalaman belanja di Bumalo</h2>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <article class="about-value-card">
                        <div class="about-value-icon"><i class="fa fa-check-circle"></i></div>
                        <h3 class="h5 font-weight-bold mb-2">Stok & Ukuran Transparan</h3>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.7;">
                            Setiap ukuran menampilkan jumlah stok yang tersedia secara nyata. Tidak ada lagi cerita pesan lalu ternyata ukuran kosong.
                        </p>
                    </article>
                </div>
                <div class="col-md-4 mb-4">
                    <article class="about-value-card">
                        <div class="about-value-icon"><i class="fa fa-truck"></i></div>
                        <h3 class="h5 font-weight-bold mb-2">Pengiriman Fleksibel</h3>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.7;">
                            Pilih ambil langsung di toko Pekanbaru tanpa biaya ongkir, kurir lokal cepat, atau ekspedisi reguler nasional.
                        </p>
                    </article>
                </div>
                <div class="col-md-4 mb-4">
                    <article class="about-value-card">
                        <div class="about-value-icon"><i class="fa fa-heart"></i></div>
                        <h3 class="h5 font-weight-bold mb-2">Dukungan Pelanggan Hangat</h3>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.7;">
                            Butuh rekomendasi sepatu sesuai lebar kaki atau aktivitas? Tim Bumalo siap membantu melalui halaman kontak atau WhatsApp.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
