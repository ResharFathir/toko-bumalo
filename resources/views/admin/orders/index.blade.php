@extends('admin.layouts.app')

@section('title', 'Pesanan pelanggan')
@section('heading', 'Pesanan pelanggan')

@section('content')
    <style>
        .admin-order-filter { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; margin-bottom: 20px; padding: 18px; }
        .admin-order-filter label { display: grid; gap: 7px; min-width: 190px; color: #c5cfee; font-size: 12px; }
        .admin-order-card { margin-bottom: 15px; overflow: hidden; }
        .admin-order-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 19px 22px; border-bottom: 1px solid rgba(169,187,236,.14); }
        .admin-order-head h3 { margin: 0 0 5px; color: #f4f6ff; font-size: 15px; font-weight: 600; }
        .admin-order-head p { margin: 0; color: #94a3c8; font-size: 12px; }
        .admin-order-body { display: grid; grid-template-columns: minmax(0, 1fr) minmax(250px, .72fr); gap: 22px; padding: 20px 22px; }
        .admin-order-items { display: grid; gap: 10px; }
        .admin-order-item { display: flex; justify-content: space-between; gap: 12px; color: #c5cfee; font-size: 12px; }
        .admin-order-item strong { display: block; margin-bottom: 3px; color: #f4f6ff; font-weight: 600; }
        .admin-order-item small { color: #94a3c8; }
        .admin-order-address { color: #aeb9e1; font-size: 12px; line-height: 1.7; white-space: pre-line; }
        .admin-order-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: end; gap: 9px; margin-top: 15px; }
        .admin-order-actions label { display: grid; gap: 6px; color: #aeb9e1; font-size: 11px; }
        .admin-order-actions select { min-height: 40px; }
        .admin-order-actions .tracking-submit { grid-column: 1 / -1; }
        .admin-order-actions .locked-status-note { grid-column: 1 / -1; margin: 0; color: #f0c98e; font-size: 11px; }
        .admin-order-status { display: inline-block; padding: 6px 9px; border: 1px solid rgba(169,187,236,.2); border-radius: 20px; color: #dce4ff; font-size: 11px; white-space: nowrap; }
        .admin-proof-box { margin-top: 12px; padding: 10px; border-radius: 10px; border: 1px solid rgba(169,187,236,.2); background: rgba(7,14,34,.35); }
        .admin-proof-box img { max-width: 180px; max-height: 140px; border-radius: 8px; object-fit: cover; display: block; margin-top: 6px; }
        @media (max-width: 720px) { .admin-order-body { grid-template-columns: 1fr; } .admin-order-head { flex-direction: column; } }
        @media (max-width: 520px) { .admin-order-filter { align-items: stretch; flex-direction: column; } .admin-order-actions { grid-template-columns: 1fr; } .admin-order-actions .tracking-submit { grid-column: auto; } }
    </style>

    <form class="card admin-order-filter" method="GET" action="{{ route('admin.orders.index') }}">
        <label style="flex: 1; min-width: 220px;">Cari pesanan
            <input class="form-control admin-input" type="search" name="q" value="{{ $search ?? '' }}" placeholder="No. pesanan, nama pelanggan, HP...">
        </label>
        <label>Tindak lanjut
            <select class="form-control admin-input" name="queue">
                <option value="">Semua pesanan</option>
                @foreach(['proof'=>'Verifikasi transfer','return'=>'Pengajuan retur','refund'=>'Menunggu refund'] as $key=>$label)
                    <option value="{{ $key }}" @selected(request('queue')===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Filter status
            <select class="form-control admin-input" name="status">
                <option value="">Semua pesanan</option>
                @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Terapkan</button>
        <a class="btn btn-subtle-neutral" href="{{ route('admin.orders.index') }}">Reset</a>
    </form>

    @if ($errors->any())
        <div class="notice mb-5 text-sm text-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    @php($statusLabels = \App\Models\Order::STATUS_LABELS)
    @forelse ($orders as $order)
        @php($isFinalizedOrder = $order->status === 'completed' && $order->payment_status === 'paid')
        <section class="card admin-order-card">
            <div class="admin-order-head">
                <div><h3>{{ $order->order_number }}</h3><p>{{ $order->customer_name }} · {{ $order->user?->email }} · {{ $order->created_at->format('d M Y, H:i') }}</p></div>
                <span class="admin-order-status">{{ $statusLabels[$order->status] ?? $order->status }}</span>
            </div>
            <div class="admin-order-body">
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
                <div>
                    <p class="admin-order-address"><strong>{{ $order->phone }}</strong><br>{{ $order->address }}<br><br>Pembayaran: {{ $order->payment_method === 'cod' ? 'Bayar saat diterima (COD)' : ($order->payment_method==='demo'?'Simulasi':'Transfer manual') }} · {{ $order->paymentStatusLabel() }}@if ($order->notes)<br><br>Catatan: {{ $order->notes }}@endif</p>

                    @if ($order->payment_proof)
                        <div class="admin-proof-box">
                            <span class="text-xs text-success">Bukti transfer diunggah pelanggan:</span>
                            <a href="{{ route('proof',$order) }}" target="_blank" rel="noopener">
                                <img src="{{ route('proof',$order) }}" alt="Bukti transfer {{ $order->order_number }}">
                            </a>
                        </div>
                    @endif

                    @include('admin.orders.actions')
                    <form class="admin-order-actions" method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        @if ($isFinalizedOrder)
                            <p class="locked-status-note">Status pesanan dan pembayaran terkunci karena pesanan sudah selesai dan lunas.</p>
                        @endif
                        <label>Status pesanan
                            <select class="form-control admin-input" name="status" aria-label="Status pesanan {{ $order->order_number }}" @disabled($order->status === 'cancelled' || $isFinalizedOrder || $order->payment_status==='refunded')>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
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
                        <label>Kurir
                            <input class="form-control admin-input" name="courier_name" value="{{ $order->courier_name }}" maxlength="120" placeholder="Contoh: JNE" @disabled($order->status === 'cancelled')>
                        </label>
                        <label>Nomor resi
                            <input class="form-control admin-input" name="tracking_number" value="{{ $order->tracking_number }}" maxlength="100" @disabled($order->status === 'cancelled')>
                        </label>
                        <label>URL pelacakan (HTTPS)
                            <input class="form-control admin-input" type="url" name="tracking_url" value="{{ $order->tracking_url }}" maxlength="2048" placeholder="https://..." @disabled($order->status === 'cancelled')>
                        </label>
                        @if ($order->status !== 'cancelled' && $order->payment_status!=='refunded')<button class="btn btn-primary tracking-submit" type="submit">Simpan status & pelacakan</button>@endif
                    </form>
                </div>
            </div>
        </section>
    @empty
        <section class="card empty-state"><strong>Belum ada pesanan</strong><br><span>Pesanan pelanggan akan tampil di sini.</span></section>
    @endforelse

    @if ($orders->hasPages())<div class="admin-pagination">{{ $orders->links() }}</div>@endif
@endsection
