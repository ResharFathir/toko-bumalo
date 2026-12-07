@extends('bumalo.layouts.app')

@section('title', 'Hubungi Kami | Bumalo.ID')
@section('meta_description', 'Hubungi tim Bumalo.ID di Jl. Durian, Pekanbaru untuk konsultasi ukuran sepatu, info stok, atau status pesanan.')

@section('content')
    <style>
        .contact-hero { padding: 54px 0 42px; background: var(--bumalo-paper); border-bottom: 1px solid var(--bumalo-border); }
        .contact-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr); gap: 28px; align-items: start; }
        .contact-card { padding: 26px; border: 1px solid var(--bumalo-border); border-radius: 18px; background: #fff; }
        .contact-info-list { display: grid; gap: 14px; margin-bottom: 22px; }
        .contact-info-item { display: flex; align-items: flex-start; gap: 13px; }
        .contact-info-icon {
            width: 40px; height: 40px; flex: 0 0 40px; border-radius: 11px;
            background: var(--bumalo-accent-soft); color: var(--bumalo-accent); display: grid; place-items: center;
        }
        .contact-info-item strong { display: block; font-size: 13.5px; color: var(--bumalo-ink); }
        .contact-info-item span { font-size: 13px; color: var(--bumalo-muted); }
        .contact-map iframe { width: 100%; height: 260px; border: 0; border-radius: 14px; }
        .contact-form { display: grid; gap: 15px; }
        .contact-field { display: grid; gap: 6px; font-size: 13px; font-weight: 700; color: var(--bumalo-ink); }
        .contact-field input, .contact-field textarea {
            width: 100%; min-height: 44px; padding: 10px 13px; border: 1px solid var(--bumalo-border);
            border-radius: 10px; background: var(--bumalo-cream); font: inherit; font-size: 13.5px; font-weight: 500;
        }
        .contact-field textarea { min-height: 120px; resize: vertical; }
        @media (max-width: 991px) { .contact-grid { grid-template-columns: 1fr; } }
    </style>

    <section class="contact-hero">
        <div class="container">
            <div class="shop-page-heading mb-0">
                <span class="eyebrow">Hubungi Bumalo.ID</span>
                <h1>Ada pertanyaan? Tim kami siap membantu.</h1>
                <p>Tanyakan ketersediaan ukuran, konsultasi model sepatu, atau kunjungi langsung toko kami di Pekanbaru.</p>
            </div>
        </div>
    </section>

    <main class="shop-page">
        <div class="container">
            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <div class="contact-grid">
                <div class="contact-card">
                    <h2 class="h5 font-weight-bold mb-3">Informasi Toko Pekanbaru</h2>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fa fa-map-marker"></i></div>
                            <div>
                                <strong>Alamat Toko</strong>
                                <span>Jl. Durian, Pekanbaru, Riau</span>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fa fa-clock-o"></i></div>
                            <div>
                                <strong>Jam Operasional</strong>
                                <span>Setiap hari, 09.00 – 21.00 WIB</span>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fa fa-envelope-o"></i></div>
                            <div>
                                <strong>Email</strong>
                                <span>bumaloid@gmail.com</span>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fa fa-instagram"></i></div>
                            <div>
                                <strong>Instagram & WhatsApp</strong>
                                <span>@bumalo.id · Chat cepat via WhatsApp</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <a href="https://wa.me/6281275001234" target="_blank" rel="noopener" class="shop-primary-button" style="background: #1f7a4c;">
                            <i class="fa fa-whatsapp"></i> Chat Langsung via WhatsApp
                        </a>
                    </div>

                    <div class="contact-map">
                        <iframe
                            title="Lokasi Toko Bumalo.ID Pekanbaru"
                            src="https://maps.google.com/maps?q=0.5166651,101.4324945&z=16&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                </div>

                <div class="contact-card">
                    <h2 class="h5 font-weight-bold mb-1">Kirim Pesan ke Tim Bumalo</h2>
                    <p class="text-muted mb-4" style="font-size: 13px;">Pesanmu akan langsung masuk ke dashboard admin kami untuk segera ditindaklanjuti.</p>

                    <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="contact-field">Nama Lengkap
                                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" placeholder="Nama kamu" maxlength="120" required>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="contact-field">Email
                                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="email@contoh.com" maxlength="255" required>
                                </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="contact-field">Nomor WhatsApp (Opsional)
                                    <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" placeholder="0812..." maxlength="25">
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="contact-field">Subjek
                                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Tanya stok ukuran 42" maxlength="160" required>
                                </label>
                            </div>
                        </div>
                        <label class="contact-field">Pesan
                            <textarea name="message" placeholder="Tulis pertanyaan atau pesanmu di sini..." maxlength="3000" required>{{ old('message') }}</textarea>
                        </label>
                        <button type="submit" class="shop-primary-button">
                            <i class="fa fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
