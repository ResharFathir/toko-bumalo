@extends('bumalo.layouts.app')

@section('title', 'Pesanan '.$order->order_number.' | Bumalo.id')

@section('content')
    @php
        $steps = ['pending' => 1, 'confirmed' => 2, 'shipped' => 3, 'completed' => 4];
        $currentStep = $steps[$order->status] ?? 0;
    @endphp
    <style>
        .order-tracker {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
            margin-bottom: 24px; padding: 22px; border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff;
        }
        .tracker-step { text-align: center; position: relative; }
        .tracker-dot {
            width: 34px; height: 34px; margin: 0 auto 8px; border-radius: 999px;
            border: 2px solid var(--bumalo-border); background: var(--bumalo-cream); color: var(--bumalo-muted);
            display: grid; place-items: center; font-size: 13px; font-weight: 800;
        }
        .tracker-step.is-done .tracker-dot { border-color: var(--bumalo-success); background: var(--bumalo-success); color: #fff; }
        .tracker-step.is-current .tracker-dot { border-color: var(--bumalo-accent); background: var(--bumalo-accent); color: #fff; }
        .tracker-step span { font-size: 12px; font-weight: 700; color: var(--bumalo-muted); }
        .tracker-step.is-done span, .tracker-step.is-current span { color: var(--bumalo-ink); }

        .order-detail-layout { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 22px; align-items: start; }
        .order-detail-card { padding: 24px; border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff; }
        .order-detail-card h2 { margin: 0 0 16px; font-size: 17px; font-weight: 800; }
        .order-detail-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; margin-bottom: 18px; }
        .customer-order-status { display: inline-flex; padding: 6px 12px; border-radius: 999px; background: #f3eee8; color: #685642; font-size: 11.5px; font-weight: 700; }
        .customer-order-status.status-completed { background: #eaf7ef; color: #1f7a4c; }
        .customer-order-status.status-cancelled { background: #fff0ee; color: #a33e30; }
        .order-detail-line { display: flex; justify-content: space-between; gap: 15px; padding: 13px 0; border-top: 1px solid #f0ebe4; font-size: 13px; }
        .order-detail-total { display: flex; justify-content: space-between; margin-top: 14px; padding-top: 15px; border-top: 1px solid var(--bumalo-border); font-size: 16px; font-weight: 800; }
        .order-info-box { padding: 14px; border-radius: 12px; background: var(--bumalo-paper); font-size: 12.5px; line-height: 1.7; color: #4a453f; }
        .payment-proof-thumb { max-width: 100%; max-height: 240px; border-radius: 10px; border: 1px solid var(--bumalo-border); object-fit: contain; }
        @media (max-width: 991px) { .order-detail-layout { grid-template-columns: minmax(0,1fr); } }
        @media (max-width: 575px) {
            .order-tracker { grid-template-columns:repeat(2,minmax(0,1fr)); padding:16px; }
            .order-detail-card { padding:16px; }
            .order-detail-head,.order-detail-line,.order-detail-total { flex-wrap:wrap; gap:8px; }
            .order-detail-line .font-weight-bold { margin-left:auto; }
            .shop-page .shop-page-heading h1 { font-size:clamp(21px,6.5vw,32px); overflow-wrap:anywhere; }
         }
    </style>

    <main class="shop-page">
        <div class="container">
            <div class="d-flex flex-wrap align-items-end justify-content-between mb-4" style="gap: 14px;">
                <div class="shop-page-heading mb-0">
                    <span class="eyebrow">Rincian Pesanan</span>
                    <h1>{{ $order->order_number }}</h1>
                    <p>Dibuat {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>

            @include('bumalo.orders.actions')
            @if (session('status'))
                <div class="shop-alert shop-success no-print"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="shop-alert no-print"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            @if ($order->status !== 'cancelled')
                <div class="order-tracker" aria-label="Status progres pesanan">
                    @foreach ([1 => 'Menunggu Konfirmasi', 2 => 'Sedang Diproses', 3 => $order->shipping_method === 'pickup' ? 'Siap Diambil' : 'Dalam Pengiriman', 4 => 'Pesanan Selesai'] as $stepNum => $stepLabel)
                        <div class="tracker-step {{ $currentStep > $stepNum ? 'is-done' : ($currentStep === $stepNum ? 'is-current' : '') }}">
                            <div class="tracker-dot">
                                @if ($currentStep > $stepNum)
                                    <i class="fa fa-check"></i>
                                @else
                                    {{ $stepNum }}
                                @endif
                            </div>
                            <span>{{ $stepLabel }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="order-detail-layout">
                <section class="order-detail-card">
                    <div class="order-detail-head">
                        <div>
                            <strong style="font-size: 16px;">Rincian produk</strong>
                            <div class="text-muted" style="font-size: 12.5px;">{{ $order->items->sum('quantity') }} pasang sepatu</div>
                        </div>
                        <span class="customer-order-status status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                    </div>

                    @foreach ($order->items as $item)
                        <div class="order-detail-line">
                            <div class="order-product">
                                @if($item->product)
                                    <img src="{{ $item->product->imageUrl() }}" alt="" width="76" height="76">
                                @endif
                                <div><strong>{{ $item->product_name }}</strong><br>
                                <small class="text-muted">{{ $item->brand }} · Ukuran {{ $item->size }} · {{ $item->quantity }} × Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</small></div>
                            </div>
                            <span class="font-weight-bold">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="order-detail-line text-muted">
                        <span>Subtotal produk</span>
                        <span>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="order-detail-line text-muted">
                        <span>Ongkir ({{ $shippingLabel }})</span>
                        <span>{{ (float) $order->shipping_cost > 0 ? 'Rp '.number_format((float) $order->shipping_cost, 0, ',', '.') : 'Gratis' }}</span>
                    </div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="order-detail-line" style="color: var(--bumalo-success); font-weight: 700;">
                            <span>Diskon voucher ({{ $order->voucher_code }})</span>
                            <span>− Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="order-detail-total">
                        <span>Total Pembayaran</span>
                        <span style="color: var(--bumalo-accent);">Rp {{ number_format($order->grandTotal(), 0, ',', '.') }}</span>
                    </div>

                    @if($order->payment_method==='midtrans' && $order->status==='pending' && $order->payment_status==='pending')
                        <div class="rail">
                            <form method="post" action="{{ route('payments.start',$order) }}">@csrf<button>Bayar via Midtrans {{ config('services.midtrans.production')?'':'(sandbox)' }}</button></form>
                            <form method="post" action="{{ route('payments.check',$order) }}">@csrf<button>Cek pembayaran</button></form>
                        </div>
                    @endif
                    @if ($order->payment_method === 'manual_transfer' && $order->status !== 'cancelled')
                        <div class="mt-4 pt-4 border-top no-print">
                            <h3 class="h6 font-weight-bold mb-2">Pembayaran Transfer Bank Manual</h3>
                            <div class="order-info-box mb-3">
                                Nominal transfer <strong>Rp {{ number_format($order->grandTotal(), 0, ',', '.') }}</strong><br>
                                <strong>{{ $order->bank_details ?? 'Bank demo' }} @if(config('services.store_demo') || str_contains(strtolower($order->bank_details ?? 'demo'),'demo')) · Simulasi, jangan transfer uang asli @endif</strong>
                            </div>

                            @if ($order->payment_proof)
                                <div class="mb-3">
                                    <p class="font-weight-bold mb-2" style="font-size: 13px; color: var(--bumalo-success);">
                                        <i class="fa fa-check-circle"></i> Bukti transfer telah diunggah:
                                    </p>
                                    <img src="{{ route('proof',$order) }}" alt="Bukti transfer {{ $order->order_number }}" class="payment-proof-thumb">
                                </div>
                            @endif

                            @if ($order->payment_status === 'pending' && $order->status==='pending')
                                <form method="POST" action="{{ route('orders.payment-proof', $order) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold" style="font-size: 12.5px;">{{ $order->payment_proof ? 'Ganti Bukti Transfer' : 'Unggah Bukti Transfer (JPG/PNG, maks 4 MB)' }}</label>
                                        <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" class="form-control-file" required>
                                    </div>
                                    <button type="submit" class="shop-primary-button" style="max-width: 250px; min-height: 42px;">
                                        <i class="fa fa-upload"></i> Kirim Bukti Transfer
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </section>

                <aside class="order-detail-card">
                    <h2>{{ $order->shipping_method === 'pickup' ? 'Pengambilan' : 'Pengiriman' }} & Pembayaran</h2>
                    <div class="order-info-box mb-3">
                        <strong>{{ $order->customer_name }}</strong><br>
                        {{ $order->phone }}<br>
                        {{ $order->address }}
                    </div>

                    @if ($order->notes)
                        <div class="order-info-box mb-3">
                            <strong>Catatan:</strong><br>{{ $order->notes }}
                        </div>
                    @endif

                    <div class="order-info-box mb-3">
                        <strong>Pengiriman:</strong> {{ $shippingLabel }}<br>
                        @if ($order->courier_name)
                            <strong>Kurir:</strong> {{ $order->courier_name }}<br>
                        @endif
                        @if ($order->tracking_number)
                            <strong>Nomor resi:</strong> {{ $order->tracking_number }}<br>
                        @endif
                        @if ($order->tracking_url)
                            <a href="{{ $order->tracking_url }}" target="_blank" rel="noopener noreferrer">Lacak paket</a><br>
                        @endif
                        <strong>Pembayaran:</strong> {{ $order->payment_method === 'cod' ? 'Bayar di Tempat / Ambil di Toko (COD)' : ($order->payment_method==='midtrans'?'Midtrans':($order->payment_method==='demo'?'Simulasi':'Transfer Bank Manual')) }}<br>
                        <strong>Status Bayar:</strong> {{ $order->paymentStatusLabel() }}
                    </div>

                    @if ($order->status === 'pending')
                        <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}? Stok sepatu akan dikembalikan.')" class="no-print mb-2">
                            @csrf
                            <button type="submit" class="shop-secondary-button mt-0" style="color: var(--bumalo-danger); border-color: #f0c7c0;">
                                <i class="fa fa-times-circle"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif

                    <a class="shop-secondary-button no-print" href="{{ route('orders.index') }}">Kembali ke Daftar Pesanan</a>
                </aside>
            </div>
        </div>
    </main>
@endsection
