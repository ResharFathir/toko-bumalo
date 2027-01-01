@extends('admin.layouts.app')

@section('title', 'Pesanan pelanggan')
@section('heading', 'Pesanan pelanggan')

@section('content')
    <form class="card admin-filter-card" method="GET" role="search" action="{{ route('admin.orders.index') }}">
        <div class="filter-grid">
            <label class="filter-field filter-search">Cari pesanan
                <input class="form-control admin-input" type="search" name="q" value="{{ $search ?? '' }}" placeholder="Nomor pesanan, nama, atau HP">
            </label>
            <label class="filter-field">Tindak lanjut
                <select class="form-control admin-input" name="queue">
                    <option value="">Semua pesanan</option>
                    @foreach(['proof'=>'Verifikasi transfer','return'=>'Pengajuan retur','refund'=>'Menunggu refund'] as $key=>$label)
                        <option value="{{ $key }}" @selected(request('queue')===$key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="filter-field">Status pesanan
                <select class="form-control admin-input" name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div class="filter-actions">
                <button class="btn btn-primary" type="submit"><i class="fa fa-filter" aria-hidden="true"></i> Terapkan</button>
                <a class="btn btn-subtle-neutral" href="{{ route('admin.orders.index') }}">Reset</a>
            </div>
        </div>
    </form>

    @if ($errors->any())
        <div class="notice mb-5 text-sm text-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    @if($orders->isNotEmpty())
        <div class="order-count"><strong>{{ $orders->total() }} pesanan</strong><span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span></div>
    @endif
    @php($statusLabels = \App\Models\Order::STATUS_LABELS)
    @forelse ($orders as $order)
        @php($isFinalizedOrder = $order->status === 'completed' && $order->payment_status === 'paid')
        <section class="card admin-order-card">
            <div class="admin-order-head">
                <div>
                    <h3>{{ $order->order_number }}</h3>
                    <p>{{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</p>
                </div>
                <span class="admin-order-status state-{{ $order->status }}">{{ $order->statusLabel() }}</span>
            </div>
            <div class="admin-order-body">
                <div>
                    <h4>Rincian pesanan</h4>
                    <div class="admin-order-items">
                        @foreach ($order->items as $item)
                            <div class="admin-order-item"><div><strong>{{ $item->product_name }}</strong><small>{{ $item->brand }} · Ukuran {{ $item->size }} · {{ $item->quantity }} pasang</small></div><span>Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</span></div>
                        @endforeach
                        <div class="admin-order-item" style="padding-top: 8px; border-top: 1px solid rgba(169,187,236,.12);">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="admin-order-item">
                            <span>Ongkir ({{ $shippingOptions[$order->shipping_method]['label'] ?? $order->shipping_method }})</span>
                            <span>{{ (float) $order->shipping_cost > 0 ? 'Rp '.number_format((float) $order->shipping_cost, 0, ',', '.') : 'Gratis' }}</span>
                        </div>
                        @if ((float) $order->discount_amount > 0)
                            <div class="admin-order-item" style="color: #3bd993;">
                                <span>Diskon ({{ $order->voucher_code }})</span>
                                <span>− Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="admin-order-item"><strong>Total Pembayaran</strong><strong>Rp {{ number_format($order->grandTotal(), 0, ',', '.') }}</strong></div>
                    </div>
                    <section class="admin-order-address">
                        <h4>{{ $order->shipping_method === 'pickup' ? 'Pengambilan' : 'Penerima' }}</h4>
                        <strong>{{ $order->customer_name }}</strong>
                        <p>{{ $order->phone }} @if($order->user?->email) &middot; {{ $order->user->email }} @endif</p>
                        <p>{{ $order->address }}</p>
                        @if($order->notes)<p class="order-note">Catatan &middot; {{ $order->notes }}</p>@endif
                    </section>
                    @include('admin.orders.actions')
                </div>
                <div>
                    <h4>{{ $order->shipping_method === 'pickup' ? 'Pembayaran dan pengambilan' : 'Pembayaran dan pengiriman' }}</h4>
                    <p class="order-payment">{{ ['cod'=>'Bayar saat diterima (COD)', 'midtrans'=>'Midtrans', 'demo'=>'Simulasi'][$order->payment_method] ?? 'Transfer manual' }}
                        <strong class="state-{{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</strong>
                    </p>
                    @if ($order->payment_proof)
                        <div class="admin-proof-box">
                            <span class="text-xs text-success">Bukti transfer diunggah pelanggan:</span>
                            <a href="{{ route('proof',$order) }}" target="_blank" rel="noopener">
                                <img src="{{ route('proof',$order) }}" alt="Bukti transfer {{ $order->order_number }}">
                            </a>
                        </div>
                    @endif

                    <form class="admin-order-actions" method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        @if ($isFinalizedOrder)
                            <p class="locked-status-note">Status pesanan dan pembayaran terkunci karena pesanan sudah selesai dan lunas.</p>
                        @endif
                        <label>Status pesanan
                            <select class="form-control admin-input" name="status" aria-label="Status pesanan {{ $order->order_number }}" @disabled($order->status === 'cancelled' || $isFinalizedOrder || $order->payment_status==='refunded')>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $order->shipping_method === 'pickup' && $value === 'shipped' ? 'Siap diambil' : $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if ($isFinalizedOrder)<input type="hidden" name="status" value="{{ $order->status }}">@endif
                        <label>Status pembayaran
                            <select class="form-control admin-input" name="payment_status" aria-label="Status pembayaran {{ $order->order_number }}" @disabled($order->status === 'cancelled' || $isFinalizedOrder || $order->payment_status==='refunded')>
                                @foreach (['pending' => 'Pembayaran menunggu', 'paid' => 'Lunas', ...($order->payment_status==='refunded'?['refunded'=>'Dikembalikan']:[])] as $value => $label)
                                    <option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if ($isFinalizedOrder)<input type="hidden" name="payment_status" value="{{ $order->payment_status }}">@endif
                        @if($order->shipping_method !== 'pickup' || $order->tracking_number || $order->courier_name || $order->tracking_url)
                        <label>Kurir
                            <input class="form-control admin-input" name="courier_name" value="{{ $order->courier_name }}" maxlength="120" placeholder="Contoh: JNE" @disabled($order->status === 'cancelled')>
                        </label>
                        <label>Nomor resi
                            <input class="form-control admin-input" name="tracking_number" value="{{ $order->tracking_number }}" maxlength="100" @disabled($order->status === 'cancelled')>
                        </label>
                        <label class="field-wide">URL pelacakan (HTTPS)
                            <input class="form-control admin-input" type="url" name="tracking_url" value="{{ $order->tracking_url }}" maxlength="2048" placeholder="https://..." @disabled($order->status === 'cancelled')>
                        </label>
                        @endif
                        @if ($order->status !== 'cancelled' && $order->payment_status!=='refunded' && !($isFinalizedOrder && $order->shipping_method === 'pickup'))
                            <button class="btn btn-primary tracking-submit" type="submit">{{ $order->shipping_method === 'pickup' ? 'Simpan status' : 'Simpan status & pelacakan' }}</button>
                        @endif
                    </form>
                </div>
            </div>
        </section>
    @empty
        <section class="card empty-state order-empty">
            <i class="fa fa-shopping-bag" aria-hidden="true"></i>
            @if(request()->anyFilled(['q','queue','status']) || $orders->currentPage() > 1)
                <h3>Pesanan tidak ditemukan</h3>
                <p>Coba kata kunci lain atau hapus filter yang digunakan.</p>
                <a href="{{ route('admin.orders.index') }}">Lihat semua pesanan</a>
            @else
                <h3>Belum ada pesanan</h3>
                <p>Pesanan baru akan muncul di sini setelah pelanggan menyelesaikan checkout.</p>
            @endif
        </section>
    @endforelse

    @if ($orders->hasPages())<div class="admin-pagination">{{ $orders->links() }}</div>@endif
@endsection
