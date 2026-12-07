@extends('bumalo.layouts.app')

@section('title', 'Profil & Alamat | Bumalo.ID')

@section('content')
    <style>
        .profile-layout { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: 24px; align-items: start; }
        .profile-card { padding: 26px; border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff; }
        .profile-avatar {
            width: 64px; height: 64px; border-radius: 999px; background: var(--bumalo-accent-soft);
            color: var(--bumalo-accent); font-size: 24px; font-weight: 800; display: grid; place-items: center; margin-bottom: 14px;
        }
        .profile-stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px; padding-top: 18px; border-top: 1px solid #f0ebe4; }
        .profile-stat { padding: 12px; border-radius: 12px; background: var(--bumalo-cream); text-align: center; }
        .profile-stat strong { display: block; font-size: 18px; font-weight: 800; color: var(--bumalo-ink); }
        .profile-stat span { font-size: 11.5px; color: var(--bumalo-muted); }
        .profile-form { display: grid; gap: 16px; }
        .profile-field { display: grid; gap: 6px; font-size: 13px; font-weight: 700; color: var(--bumalo-ink); }
        .profile-field input, .profile-field textarea {
            width: 100%; min-height: 44px; padding: 10px 13px; border: 1px solid var(--bumalo-border);
            border-radius: 10px; background: var(--bumalo-cream); font: inherit; font-size: 13.5px; font-weight: 500;
        }
        .profile-field textarea { min-height: 95px; resize: vertical; }
        @media (max-width: 991px) { .profile-layout { grid-template-columns: 1fr; } }
    </style>

    <main class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Akun Pelanggan</span>
                <h1>Profil & Alamat Pengiriman</h1>
                <p>Simpan informasi kontak dan alamat agar proses checkout berikutnya jauh lebih cepat.</p>
            </div>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <div class="profile-layout">
                <aside class="profile-card">
                    <div class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    <h2 class="h5 font-weight-bold mb-1">{{ $user->name }}</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">{{ $user->email }}</p>

                    <div class="profile-stat-row">
                        <a href="{{ route('orders.index') }}" class="profile-stat">
                            <strong>{{ $orderCount }}</strong>
                            <span>Pesanan</span>
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="profile-stat">
                            <strong>{{ $wishlistCount }}</strong>
                            <span>Favorit</span>
                        </a>
                    </div>
                </aside>

                <div class="d-grid" style="gap: 22px;">
                    <section class="profile-card">
                        <h2 class="h5 font-weight-bold mb-3">Informasi Pribadi & Alamat</h2>
                        <form class="profile-form" method="POST" action="{{ route('profile.update') }}">
                            @csrf @method('PATCH')
                            <label class="profile-field">Nama Lengkap
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="120" required>
                            </label>
                            <label class="profile-field">Email (tidak dapat diubah)
                                <input type="email" value="{{ $user->email }}" disabled style="opacity: .65;">
                            </label>
                            <label class="profile-field">Nomor Telepon / WhatsApp
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" maxlength="25">
                            </label>
                            <label class="profile-field">Alamat Pengiriman Utama
                                <textarea name="address" placeholder="Tuliskan alamat lengkap untuk pengiriman..." maxlength="1200">{{ old('address', $user->address) }}</textarea>
                            </label>
                            <div>
                                <button type="submit" class="shop-primary-button" style="max-width: 240px;">Simpan Perubahan</button>
                            </div>
                        </form>
                    </section>

                    <section class="profile-card">
                        <h2 class="h5 font-weight-bold mb-3">Ubah Kata Sandi</h2>
                        <form class="profile-form" method="POST" action="{{ route('profile.password') }}">
                            @csrf @method('PATCH')
                            <label class="profile-field">Kata Sandi Saat Ini
                                <input type="password" name="current_password" autocomplete="current-password" required>
                            </label>
                            <label class="profile-field">Kata Sandi Baru (minimal 8 karakter)
                                <input type="password" name="password" autocomplete="new-password" required>
                            </label>
                            <label class="profile-field">Konfirmasi Kata Sandi Baru
                                <input type="password" name="password_confirmation" autocomplete="new-password" required>
                            </label>
                            <div>
                                <button type="submit" class="shop-secondary-button mt-0" style="max-width: 240px;">Perbarui Kata Sandi</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>
@endsection
