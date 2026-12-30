@extends('bumalo.layouts.app')

@section('title', 'Keranjang Belanja | Bumalo.id')

@section('content')
    <style>
        .cart-layout { display: grid; grid-template-columns: minmax(0, 1fr) 370px; gap: 26px; align-items: start; }
        .cart-items, .cart-summary { border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff; }
        .cart-item { display: grid; grid-template-columns: 112px minmax(0, 1fr) auto; gap: 18px; align-items: center; padding: 20px; border-bottom: 1px solid #f0ebe4; }
        .cart-item:last-child { border-bottom: 0; }
        .cart-item-image { width: 112px; height: 108px; border-radius: 12px; background: #f1efec; object-fit: cover; }
        .cart-item h2 { margin: 0 0 6px; font-size: 15.5px; font-weight: 700; }
        .cart-item-meta { margin: 0 0 8px; color: var(--bumalo-muted); font-size: 12.5px; }
        .cart-item-price { color: var(--bumalo-accent); font-size: 14.5px; font-weight: 800; }
        .cart-item-quantity { display: flex; align-items: center; gap: 8px; margin-top: 12px; }
        .cart-item-quantity input { width: 72px; height: 38px; padding: 0 10px; border: 1px solid var(--bumalo-border); border-radius: 8px; text-align: center; font-weight: 600; }
        .cart-small-button { height: 38px; padding: 0 13px; border: 1px solid var(--bumalo-border); border-radius: 8px; background: var(--bumalo-cream); color: var(--bumalo-ink); font-size: 12px; font-weight: 700; cursor: pointer; }
        .cart-small-button:hover { border-color: var(--bumalo-ink); }
        .cart-item-remove { align-self: start; border: 0; background: transparent; color: #8d8179; font-size: 12.5px; font-weight: 600; cursor: pointer; }
        .cart-item-remove:hover { color: var(--bumalo-danger); }
        .cart-unavailable { margin-top: 7px; color: var(--bumalo-danger); font-size: 12px; font-weight: 600; }

        .cart-summary { position: sticky; top: 96px; padding: 24px; }
        .cart-summary h2 { margin: 0 0 18px; font-size: 18px; font-weight: 800; }
        .cart-voucher-box { margin-bottom: 18px; padding: 14px; border-radius: 12px; background: var(--bumalo-paper); border: 1px solid var(--bumalo-border); }
        .cart-voucher-form { display: flex; gap: 8px; }
        .cart-voucher-form input {
            flex: 1; min-width: 0; height: 40px; padding: 0 12px; border: 1px solid var(--bumalo-border);
            border-radius: 9px; background: #fff; font-size: 13px; text-transform: uppercase; font-weight: 600;
        }
        .cart-voucher-form button {
            height: 40px; padding: 0 14px; border: 0; border-radius: 9px; background: var(--bumalo-ink);
            color: #fff; font-size: 12.5px; font-weight: 700; cursor: pointer;
        }
        .cart-voucher-form button:hover { background: var(--bumalo-accent); }
        .cart-voucher-applied {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 10px 12px; border-radius: 9px; background: #effaf3; border: 1px solid #bfe2cd; color: #1e623d; font-size: 12.5px;
        }
        .cart-summary-line { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 12px; color: var(--bumalo-muted); font-size: 13.5px; }
        .cart-summary-line.discount { color: var(--bumalo-success); font-weight: 700; }
        .cart-summary-total { display: flex; justify-content: space-between; gap: 12px; margin: 16px 0; padding-top: 16px; border-top: 1px solid #eee9e3; color: var(--bumalo-ink); font-size: 16.5px; font-weight: 800; }
        .cart-summary-note { margin: 0 0 16px; color: var(--bumalo-muted); font-size: 12px; line-height: 1.6; }
        .cart-empty { padding: 60px 24px; border: 1px dashed #d8d0c8; border-radius: 18px; background: #fff; text-align: center; }

        @media (max-width: 991px) { .cart-layout { grid-template-columns: 1fr; } .cart-summary { position: static; } }
        @media (max-width: 500px) {
            .cart-item { grid-template-columns: 80px minmax(0, 1fr); gap: 13px; padding: 15px; }
            .cart-item-image { width: 80px; height: 84px; }
            .cart-item-remove { grid-column: 2; justify-self: start; }
        }
    </style>

    <main class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Belanja Bumalo</span>
                <h1>Keranjang Belanja</h1>
                <p>{{ $cartQuantity }} pasang sepatu siap untuk checkout.</p>
            </div>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if (! empty($voucherWarning))
                <div class="shop-alert"><i class="fa fa-info-circle"></i> {{ $voucherWarning }}</div>
            @endif
            @if ($errors->any())
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            @if ($items === [])
                <div class="cart-empty">
                    <i class="fa fa-shopping-cart fa-2x mb-3" style="color: var(--bumalo-accent);" aria-hidden="true"></i>
                    <h2 class="h4 font-weight-bold mb-2">Keranjangmu masih kosong</h2>
                    <p class="text-muted mb-4" style="font-size: 14px;">Jelajahi koleksi Bumalo.id dan temukan sepatu olahraga favoritmu.</p>
                    <a class="shop-primary-button" style="max-width: 240px;" href="{{ route('products') }}">Jelajahi Produk</a>
                </div>
            @else
                <div class="cart-layout">
                    <div class="cart-items">
                        @foreach ($items as $item)
                            <article class="cart-item">
                                <a href="{{ route('products.show', $item['product']) }}">
                                    <img class="cart-item-image" src="{{ $item['product']->imageUrl() }}" alt="{{ $item['product']->name }}">
                                </a>
                                <div>
                                    <h2><a href="{{ route('products.show', $item['product']) }}">{{ $item['product']->name }}</a></h2>
                                    @if($item['product']->isReferencePhoto())<small>Foto referensi</small>@endif
                                    <p class="cart-item-meta">{{ $item['product']->brand }} · Ukuran {{ $item['size'] }} · {{ $item['stock'] }} tersedia</p>
                                    <span class="cart-item-price">Rp {{ number_format((float) $item['line_total'], 0, ',', '.') }}</span>
                                    @if (! $item['available'])
                                        <p class="cart-unavailable">Stok tidak mencukupi atau produk sedang tidak aktif.</p>
                                    @endif
                                    <form class="cart-item-quantity" method="POST" action="{{ route('cart.items.update') }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <input type="hidden" name="size" value="{{ $item['size'] }}">
                                        <label class="sr-only" for="quantity-{{ $item['product']->id }}-{{ $loop->index }}">Jumlah {{ $item['product']->name }}</label>
                                        <input id="quantity-{{ $item['product']->id }}-{{ $loop->index }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $item['stock']) }}" required>
                                        <button class="cart-small-button" type="submit">Perbarui</button>
                                    </form>
                                </div>
                                <form method="POST" action="{{ route('cart.items.destroy') }}">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <input type="hidden" name="size" value="{{ $item['size'] }}">
                                    <button class="cart-item-remove" type="submit"><i class="fa fa-trash-o mr-1"></i> Hapus</button>
                                </form>
                            </article>
                        @endforeach
                    </div>

                    <aside class="cart-summary">
                        <h2>Ringkasan Pesanan</h2>

                        <div class="cart-voucher-box">
                            <span style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 8px;">Punya Kode Promo?</span>
                            @if ($appliedVoucher)
                                <div class="cart-voucher-applied">
                                    <div>
                                        <strong>{{ $appliedVoucher->code }}</strong>
                                        <div style="font-size: 11px;">{{ $appliedVoucher->name }}</div>
                                    </div>
                                    <form method="POST" action="{{ route('cart.voucher.remove') }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="border: 0; background: transparent; color: #9b3528; font-size: 12px; font-weight: 700; cursor: pointer;">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <form class="cart-voucher-form" method="POST" action="{{ route('cart.voucher.apply') }}">
                                    @csrf
                                    <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: BUMALO10" maxlength="40" required>
                                    <button type="submit">Pakai</button>
                                </form>
                            @endif
                        </div>

                        <div class="cart-summary-line"><span>Jumlah item</span><span>{{ $cartQuantity }} pasang</span></div>
                        <div class="cart-summary-line"><span>Subtotal produk</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                        @if ($discount > 0)
                            <div class="cart-summary-line discount"><span>Diskon voucher</span><span>− Rp {{ number_format($discount, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="cart-summary-total">
                            <span>Estimasi total</span>
                            <span>Rp {{ number_format(max(0, $subtotal - $discount), 0, ',', '.') }}</span>
                        </div>
                        <p class="cart-summary-note">Ongkos kirim dapat dipilih pada langkah checkout berikutnya (tersedia opsi Gratis Ambil di Toko Pekanbaru).</p>

                        @auth
                            @if (auth()->user()->role === 'customer')
                                <a class="shop-primary-button {{ collect($items)->contains(fn ($item) => ! $item['available']) ? 'disabled' : '' }}" href="{{ route('checkout.create') }}">
                                    Lanjut ke Checkout <i class="fa fa-arrow-right"></i>
                                </a>
                            @else
                                <p class="cart-summary-note">Masuk sebagai akun pelanggan untuk melakukan checkout.</p>
                            @endif
                        @else
                            <a class="shop-primary-button" href="{{ route('checkout.create') }}">Masuk untuk Checkout</a>
                        @endauth
                        <a class="shop-secondary-button" href="{{ route('products') }}">Lanjut Belanja</a>
                    </aside>
                </div>
            @endif
        </div>
    </main>
@endsection
