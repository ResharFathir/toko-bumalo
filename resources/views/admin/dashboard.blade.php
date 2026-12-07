@extends('admin.layouts.app')

@section('title', 'Dashboard admin')
@section('heading', 'Ringkasan toko')

@section('content')
    <div class="admin-page-head">
        <div><p>Halo, {{ auth()->user()->name }} 👋</p><h2>Pantau toko Bumalo</h2></div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-subtle-neutral">Pesan masuk @if ($unreadMessageCount > 0)<span class="ml-1 rounded-full bg-highlight px-2 py-1 text-xs text-primary">{{ $unreadMessageCount }}</span>@endif</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-subtle-neutral">Pesanan masuk @if ($pendingOrderCount > 0)<span class="ml-1 rounded-full bg-highlight px-2 py-1 text-xs text-primary">{{ $pendingOrderCount }}</span>@endif</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah produk</a>
        </div>
    </div>

    <div class="stat-grid">
        <article class="card stat-card">
            <p class="stat-label">Pendapatan terkonfirmasi</p>
            <p class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="stat-meta stat-positive">{{ number_format($totalOrderCount) }} total pesanan</p>
        </article>
        <article class="card stat-card">
            <p class="stat-label">Produk aktif</p>
            <p class="stat-value">{{ number_format($activeProductCount) }}</p>
            <p class="stat-meta">Dari {{ number_format($productCount) }} total produk</p>
        </article>
        <article class="card stat-card">
            <p class="stat-label">Stok menipis</p>
            <p class="stat-value">{{ number_format($lowStockCount) }}</p>
            <p class="stat-meta stat-warning">5 pasang atau kurang</p>
        </article>
        <article class="card stat-card">
            <p class="stat-label">Pelanggan & Promo</p>
            <p class="stat-value">{{ number_format($customerCount) }}</p>
            <p class="stat-meta">{{ number_format($activeVoucherCount) }} voucher aktif</p>
        </article>
    </div>

    <section class="card admin-section">
        <div class="admin-section-head">
            <div><h3>Pesanan terbaru</h3><p>Pantau pesanan pelanggan yang baru masuk</p></div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary no-underline">Kelola pesanan →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr></thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->customer_name }}<br><span class="text-xs text-subtle">{{ $order->phone }}</span></td>
                            <td>{{ $order->items->sum('quantity') }} pasang</td>
                            <td>Rp {{ number_format($order->grandTotal(), 0, ',', '.') }}</td>
                            <td><span class="badge badge-subtle-neutral">{{ $order->statusLabel() }}</span></td>
                            <td><span class="badge {{ $order->payment_status === 'paid' ? 'badge-subtle-success' : 'badge-subtle-warning' }}">{{ $order->paymentStatusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">Belum ada pesanan pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card admin-section">
        <div class="admin-section-head">
            <div><h3>Produk terbaru</h3><p>Perubahan katalog terbaru</p></div>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-primary no-underline">Kelola semua produk →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Nama produk</th><th>Brand</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td><td>{{ $product->brand }}</td><td>{{ $product->category }}</td>
                            <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td><td><span class="block">{{ $product->stock }}</span>@if ($product->sizeStocks->isNotEmpty())<span class="block text-xs text-subtle">{{ $product->sizeStocks->map(fn ($sizeStock) => $sizeStock->size.': '.$sizeStock->stock)->implode(' · ') }}</span>@endif</td>
                            <td><a class="text-primary no-underline" href="{{ route('admin.products.edit', $product) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">Belum ada produk. Jalankan seeder untuk memuat koleksi awal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
