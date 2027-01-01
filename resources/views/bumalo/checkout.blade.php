@extends('bumalo.layouts.app')

@section('title', 'Checkout | Bumalo.id')

@section('content')
    @php
        $selectedShipping = old('shipping_method', 'pickup');
        $initialShippingCost = $shippingOptions[$selectedShipping]['cost'] ?? 0;
        $initialTotal = max(0, $subtotal + $initialShippingCost - $discount);
    @endphp
    <style>
        .checkout-layout { display: grid; grid-template-columns: minmax(0, 1fr) 370px; gap: 26px; align-items: start; }
        .checkout-card { padding: clamp(20px, 4vw, 30px); border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff; }
        .checkout-card h2 { margin: 0 0 20px; font-size: 19px; font-weight: 800; }
        .checkout-form { display: grid; gap: 18px; }
        .checkout-field { display: grid; gap: 7px; color: var(--bumalo-ink); font-size: 13px; font-weight: 700; }
        .checkout-field > input, .checkout-field textarea {
            width: 100%; min-height: 46px; padding: 11px 14px; border: 1px solid var(--bumalo-border);
            border-radius: 10px; background: var(--bumalo-cream); color: var(--bumalo-ink); font: inherit; font-size: 13.5px; font-weight: 500;
        }
        .checkout-field textarea { min-height: 100px; resize: vertical; }
        .checkout-options { display: grid; gap: 10px; }
        .checkout-option-card {
            display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
            padding: 14px; border: 1.5px solid var(--bumalo-border); border-radius: 12px;
            background: var(--bumalo-cream); cursor: pointer; transition: border-color .2s ease, background .2s ease;
            margin: 0;
        }
        .checkout-option-card:has(input:checked) { border-color: var(--bumalo-ink); background: #fff; box-shadow: 0 8px 20px rgba(30, 29, 26, .06); }
        .checkout-option-left { display: flex; align-items: flex-start; gap: 11px; }
        .checkout-option-left input { margin-top: 3px; accent-color: var(--bumalo-accent); }
        .checkout-option-left strong { display: block; font-size: 13.5px; color: var(--bumalo-ink); }
        .checkout-option-left span { display: block; margin-top: 3px; color: var(--bumalo-muted); font-size: 12px; font-weight: 400; line-height: 1.5; }
        .checkout-option-price { font-size: 13px; font-weight: 800; color: var(--bumalo-accent); white-space: nowrap; }
        .checkout-bank-info {
            padding: 14px; border-radius: 11px; background: var(--bumalo-paper); border: 1px solid var(--bumalo-border);
            font-size: 12.5px; color: #4a453f; line-height: 1.65;
        }
        .checkout-summary-item { display: flex; justify-content: space-between; gap: 15px; padding: 11px 0; border-bottom: 1px solid #f0ebe4; font-size: 13px; }
        .checkout-summary-item strong { display: block; color: var(--bumalo-ink); }
        .checkout-summary-item small { color: var(--bumalo-muted); }
        .checkout-summary-line { display: flex; justify-content: space-between; gap: 12px; margin-top: 10px; font-size: 13px; color: var(--bumalo-muted); }
        .checkout-summary-total { display: flex; justify-content: space-between; gap: 12px; margin: 16px 0; padding-top: 14px; border-top: 1px solid var(--bumalo-border); color: var(--bumalo-ink); font-size: 17px; font-weight: 800; }

        @media (max-width: 991px) { .checkout-layout { grid-template-columns: 1fr; } }
    </style>

    <main class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Satu Langkah Lagi</span>
                <h1>Checkout Pesanan</h1>
                <p>Lengkapi detail pengiriman dan metode pembayaran pilihanmu.</p>
            </div>

            @if ($errors->any())
                <div class="shop-alert" role="alert"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <div class="checkout-layout">
                <section class="checkout-card">
                    <h2>Informasi Penerima & Pengiriman</h2>
                    <form id="checkout-form" class="checkout-form" method="POST" action="{{ route('checkout.store') }}">
                        @csrf
                        @if($direct)<input type="hidden" name="direct" value="1"><p>Beli sekarang · Isi keranjang dan vouchernya tetap tersimpan.</p>@endif
                        @if($addresses->isNotEmpty())
                            <label class="checkout-field">Buku alamat
                                <select class="form-control" onchange="const o=this.selectedOptions[0];if(this.value){for(const k of ['customer_name','phone','address'])this.form.elements[k].value=o.getAttribute('data-'+k);this.form.elements.save_profile.checked=false}">
                                    <option value="">Pilih alamat tersimpan</option>
                                    @foreach($addresses as $a)
                                        <option value="{{ $a->id }}" data-customer_name="{{ $a->recipient }}" data-phone="{{ $a->phone }}" data-address="{{ $a->address }}">{{ $a->label }} · {{ $a->recipient }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                        <label class="checkout-field">Nama Lengkap
                            <input name="customer_name" value="{{ old('customer_name', $customer->name) }}" maxlength="120" autocomplete="name" required>
                        </label>
                        <label class="checkout-field">Nomor Telepon
                            <input name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="25" placeholder="Contoh: 081234567890" autocomplete="tel" inputmode="tel" required>
                        </label>
                        <label class="checkout-field" id="address-field">Alamat Lengkap Pengiriman
                            <textarea name="address" maxlength="1200" placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota..." autocomplete="street-address">{{ old('address', $customer->address) }}</textarea>
                        </label>
                        <label class="checkout-field" id="postal-field">Kode pos tujuan
                            <input name="postal_code" inputmode="numeric" autocomplete="postal-code" maxlength="5" pattern="[0-9]{5}" value="{{ old('postal_code') }}" placeholder="5 digit">
                        </label>
                        <label id="save-address" style="gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--bumalo-muted); cursor: pointer;">
                            <input type="checkbox" name="save_profile" value="1" @checked(old("save_profile")) style="accent-color: var(--bumalo-accent);">
                            Simpan nomor telepon & alamat ini ke profil saya untuk checkout berikutnya
                        </label>

                        <div class="checkout-field">Metode Pengiriman
                            <div class="checkout-options">
                                @foreach ($shippingOptions as $option)
                                    <label class="checkout-option-card">
                                        <span class="checkout-option-left">
                                            <input type="radio" name="shipping_method" value="{{ $option['key'] }}" data-shipping-cost="{{ $option['cost'] }}" @checked($selectedShipping === $option['key'])>
                                            <span>
                                                <strong>{{ $option['label'] }}</strong>
                                                <span>{{ $option['description'] }} ({{ $option['eta'] }})</span>
                                            </span>
                                        </span>
                                        <span class="checkout-option-price">
                                            {{ $option['cost'] > 0 ? 'Rp '.number_format($option['cost'], 0, ',', '.') : 'Gratis' }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="checkout-field">Metode Pembayaran
                            <div class="checkout-options">
                                <label class="checkout-option-card">
                                    <span class="checkout-option-left">
                                        <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                                        <span>
                                            <strong>Bayar di Tempat / Saat Ambil (COD)</strong>
                                            <span>Bayar tunai kepada kurir saat paket tiba atau saat ambil di toko.</span>
                                        </span>
                                    </span>
                                </label>
                                @if(in_array('manual_transfer',$methods))
                                <label class="checkout-option-card">
                                    <span class="checkout-option-left">
                                        <input type="radio" name="payment_method" value="manual_transfer" @checked(old('payment_method') === 'manual_transfer')>
                                        <span>
                                            <strong>Transfer Bank Manual</strong>
                                            <span>Unggah bukti pembayaran untuk verifikasi admin.</span>
                                        </span>
                                    </span>
                                </label>
                                @endif
                                @if(in_array('midtrans',$methods))
                                <label class="checkout-option-card"><span class="checkout-option-left">
                                    <input type="radio" name="payment_method" value="midtrans" @checked(old('payment_method')==='midtrans')>
                                    <span><strong>Midtrans {{ config('services.midtrans.production')?'':'· Sandbox' }}</strong><span>QRIS dan virtual account sesuai opsi merchant</span></span>
                                </span></label>
                                @endif
                                @if(in_array('demo',$methods))
                                <label class="checkout-option-card"><span class="checkout-option-left">
                                    <input type="radio" name="payment_method" value="demo" @checked(old('payment_method')==='demo')>
                                    <span><strong>Simulasi pembayaran instan</strong><span>Klik bayar di halaman pesanan. Tanpa transfer uang.</span></span>
                                </span></label>
                                @endif
                            </div>
                            <div class="checkout-bank-info mt-1">
                                @if(in_array('demo',$methods))<strong>Rekening simulasi</strong> {{ $bank }} · Jangan kirim uang asli.
                                @elseif(!str_contains(strtolower($bank),'demo'))<strong>Rekening toko</strong> {{ $bank }}@endif
                            </div>
                        </div>

                        <label class="checkout-field">Catatan Pesanan (Opsional)
                            <textarea name="notes" style="min-height: 75px;" placeholder="Contoh: Kirim sore hari atau tolong siapkan kotak tambahan..." maxlength="1000">{{ old('notes') }}</textarea>
                        </label>
                    </form>
                </section>

                <aside class="checkout-card" style="position: sticky; top: 96px;">
                    <h2>Ringkasan Belanja</h2>
                    @foreach ($items as $item)
                        <div class="checkout-summary-item">
                            <div>
                                <strong>{{ $item['product']->displayName() }}</strong>
                                <small>Ukuran {{ $item['size'] }} × {{ $item['quantity'] }}</small>
                            </div>
                            <span class="font-weight-bold">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="checkout-summary-line mt-3">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="checkout-summary-line">
                        <span>Ongkos kirim</span>
                        <span data-summary-shipping>{{ $initialShippingCost > 0 ? 'Rp '.number_format($initialShippingCost, 0, ',', '.') : 'Gratis' }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="checkout-summary-line" style="color: var(--bumalo-success); font-weight: 700;">
                            <span>Diskon ({{ $appliedVoucher?->code }})</span>
                            <span>− Rp {{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="checkout-summary-total">
                        <span>Total Bayar</span>
                        <span data-summary-total>Rp {{ number_format($initialTotal, 0, ',', '.') }}</span>
                    </div>

                    <button class="shop-primary-button" type="submit" form="checkout-form">
                        <i class="fa fa-lock"></i> Buat Pesanan Sekarang
                    </button>
                    <a class="shop-secondary-button" href="{{ route('cart.index') }}">Kembali ke Keranjang</a>
                </aside>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        (() => {
            const subtotal = {{ (float) $subtotal }};
            const discount = {{ (float) $discount }};
            const shippingEl = document.querySelector('[data-summary-shipping]');
            const totalEl = document.querySelector('[data-summary-total]');
            const formatRupiah = (amount) => 'Rp ' + Math.round(amount).toLocaleString('id-ID');

            const form = document.getElementById('checkout-form');
            const zones = @json($shippingOptions['regular']['zones']);
            const postal = form.elements.postal_code;
            const update = () => {
                const radio = form.querySelector('[name=shipping_method]:checked');
                const regular = radio.value === 'regular';
                const pickup = radio.value === 'pickup';
                document.getElementById('postal-field').style.display = regular ? '' : 'none';
                document.getElementById('address-field').style.display = pickup ? 'none' : '';
                document.getElementById('save-address').style.display = pickup ? 'none' : '';
                postal.required = regular;
                postal.disabled = !regular;
                form.elements.address.required = !pickup;
                const zone = Object.keys(zones).sort((a,b)=>b.length-a.length).find(code=>postal.value.startsWith(code));
                const cost = regular && zone ? Number(zones[zone]) : Number(radio.dataset.shippingCost);
                form.querySelector('[value=regular]').closest('label').querySelector('.checkout-option-price').textContent = formatRupiah(zone ? zones[zone] : @json($shippingOptions['regular']['cost']));
                shippingEl.textContent = cost > 0 ? formatRupiah(cost) : 'Gratis';
                totalEl.textContent = formatRupiah(Math.max(0,subtotal+cost-discount));
            };
            form.addEventListener('change',update);
            postal.addEventListener('input',update);
            update();
        })();
    </script>
@endpush
