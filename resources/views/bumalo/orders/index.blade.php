@extends('bumalo.layouts.app')

@section('title', 'Pesanan Saya | Bumalo.id')

@section('content')
    <style>
        .orders-filter-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .orders-pill {
            padding: 7px 15px; border-radius: 999px; border: 1px solid var(--bumalo-border);
            background: #fff; color: var(--bumalo-ink); font-size: 12.5px; font-weight: 600;
        }
        .orders-pill.active, .orders-pill:hover { background: var(--bumalo-ink); border-color: var(--bumalo-ink); color: #fff; }
        .customer-order-list { display: grid; gap: 15px; }
        .customer-order-card { padding: 22px; border: 1px solid var(--bumalo-border); border-radius: 16px; background: #fff; }
        .customer-order-top, .customer-order-bottom { display: flex; justify-content: space-between; align-items: center; gap: 15px; }
        .customer-order-number { margin: 0 0 4px; color: var(--bumalo-ink); font-size: 15px; font-weight: 800; }
        .customer-order-date { margin: 0; color: var(--bumalo-muted); font-size: 12px; }
        .customer-order-status { display: inline-flex; padding: 6px 12px; border-radius: 999px; background: #f3eee8; color: #685642; font-size: 11.5px; font-weight: 700; }
        .customer-order-status.status-confirmed, .customer-order-status.status-shipped { background: #eaf2ff; color: #22549c; }
        .customer-order-status.status-completed { background: #eaf7ef; color: #1f7a4c; }
        .customer-order-status.status-cancelled { background: #fff0ee; color: #a33e30; }
        .customer-order-bottom { margin-top: 16px; padding-top: 14px; border-top: 1px solid #f0ebe4; color: var(--bumalo-muted); font-size: 12.5px; }
        .customer-order-bottom strong { color: var(--bumalo-ink); font-size: 15px; }
        .customer-order-link { color: var(--bumalo-accent); font-weight: 700; font-size: 13px; }
        .customer-orders-empty { padding: 54px 20px; border: 1px dashed #d8d0c8; border-radius: 16px; background: #fff; text-align: center; }
        .customer-order-card { overflow-wrap: anywhere; }
        .customer-order-top { padding-bottom:16px; border-bottom:1px solid var(--bumalo-border); flex-wrap:wrap; }
        .customer-order-link { display:inline-flex; align-items:center; padding:10px 16px; border-radius:30px; background:#111; color:#fff; }
        .customer-order-link:hover { background:#333; color:white; }
        @media (max-width: 575px) {
            .customer-order-card { padding:16px; }
            .customer-order-bottom { align-items:stretch; flex-direction:column; }
            .customer-order-link { justify-content:center; }
        }
    </style>

    <main class="shop-page">
        <div class="container">
            <div class="shop-page-heading">
                <span class="eyebrow">Akun Pelanggan</span>
                <h1>Pesanan Saya</h1>
                <p>Pantau status pengemasan, pengiriman, dan riwayat belanjamu di Bumalo.id.</p>
            </div>

            @if (session('status'))
                <div class="shop-alert shop-success"><i class="fa fa-check-circle"></i> {{ session('status') }}</div>
            @endif

            @php($orderStatusLabels = \App\Models\Order::STATUS_LABELS)
            <div class="orders-filter-pills">
                <a href="{{ route('orders.index') }}" class="orders-pill {{ empty($status) ? 'active' : '' }}">Semua</a>
                @foreach ($orderStatusLabels as $key => $label)
                    <a href="{{ route('orders.index', ['status' => $key]) }}" class="orders-pill {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            @if ($orders->isEmpty())
                <div class="customer-orders-empty">
                    <i class="fa fa-shopping-cart fa-2x mb-3" style="color: var(--bumalo-accent);"></i>
                    <h2 class="h5 font-weight-bold">{{ $status ? 'Tidak ada pesanan dengan status ini' : 'Belum ada pesanan' }}</h2>
                    @if($status)
                        <a href="{{ route('orders.index') }}" class="customer-order-link">Lihat semua pesanan</a>
                    @else
                    <p class="text-muted mb-4" style="font-size: 13.5px;">Produk yang kamu checkout akan tercatat rapi di sini.</p>
                    <a class="shop-primary-button" style="max-width: 220px;" href="{{ route('products') }}">Mulai Belanja</a>
                    @endif
                </div>
            @else
                <div class="customer-order-list">
                    @foreach ($orders as $order)
                        <article class="customer-order-card">
                            <div class="customer-order-top">
                                <div>
                                    <p class="customer-order-number">{{ $order->order_number }}</p>
                                    <p class="customer-order-date">{{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB · {{ $order->items->sum('quantity') }} pasang sepatu</p>
                                </div>
                                <span class="customer-order-status status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                            </div>
                            @foreach ($order->items->take(2) as $item)
                                <div class="order-product">
                                    @if($item->product)
                                        <img src="{{ $item->product->imageUrl() }}" alt="" loading="lazy" width="76" height="76">
                                    @endif
                                    <div>
                                        <strong>{{ $item->product_name }}</strong>
                                        <p>EU {{ $item->size }} &middot; {{ $item->quantity }} pasang</p>
                                    </div>
                                </div>
                            @endforeach
                            @if($order->items->count() > 2)
                                <p class="customer-order-date">+ {{ $order->items->count() - 2 }} produk lainnya</p>
                            @endif
                            <div class="customer-order-bottom">
                                <div>
                                    <span>Total pembayaran</span><br>
                                    <strong>Rp {{ number_format($order->grandTotal(), 0, ',', '.') }}</strong>
                                </div>
                                <a class="customer-order-link" href="{{ route('orders.show', $order) }}">
                                    Lihat Rincian & Lacak <i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($orders->hasPages())
                    <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
                @endif
            @endif
        </div>
    </main>
@endsection
