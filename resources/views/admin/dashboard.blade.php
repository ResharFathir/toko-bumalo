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

    <style>
        .business-chart-section { margin-top: 28px; overflow: hidden; }
        .business-chart-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; padding: 22px 26px; border-bottom: 1px solid rgba(169,187,236,.14); }
        .business-chart-header h3 { margin: 0 0 5px !important; }
        .business-chart-header p { margin: 0; color: #aeb9e1; font-size: 13px; }
        .business-chart-filter { display: grid; grid-template-columns: minmax(190px, 1fr) repeat(3, minmax(145px, .7fr)) auto; align-items: end; gap: 14px; padding: 20px 26px; border-bottom: 1px solid rgba(169,187,236,.14); }
        .business-chart-field { display: grid; min-width: 0; gap: 8px; color: #c5cfee; font-size: 12px; }
        .business-chart-actions { display: flex; align-items: center; gap: 9px; }
        .business-chart-content { padding: 20px 26px 24px; }
        .business-chart-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .business-chart-note { margin: 0; color: #94a3c8; font-size: 12px; }
        .business-chart-types { display: flex; gap: 6px; padding: 4px; border: 1px solid rgba(169,187,236,.18); border-radius: 10px; background: rgba(7,14,34,.3); }
        .business-chart-type { padding: 7px 11px; border: 0; border-radius: 7px; background: transparent; color: #aeb9e1; font: inherit; font-size: 12px; cursor: pointer; }
        .business-chart-type[aria-pressed="true"] { background: rgba(203,60,255,.18); color: #f3d7ff; }
        .business-chart-type:focus-visible { outline: 2px solid #db7bff; outline-offset: 2px; }
        .business-chart-plot { display: block; width: 100%; min-height: 220px; overflow: visible; }
        .business-chart-empty { margin: 0; padding: 12px; color: #aeb9e1; font-size: 13px; text-align: center; }
        .business-chart-empty[hidden] { display: none; }
        @media (max-width: 1050px) { .business-chart-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); } .business-chart-actions { align-self: end; } }
        @media (max-width: 680px) { .business-chart-header { flex-direction: column; padding: 18px; } .business-chart-filter { grid-template-columns: 1fr; gap: 12px; padding: 18px; } .business-chart-actions { justify-content: space-between; } .business-chart-content { padding: 16px 10px 20px; } .business-chart-toolbar { align-items: flex-start; flex-direction: column; padding: 0 8px; } .business-chart-plot { min-height: 180px; } }
    </style>

    <section class="card business-chart-section" aria-labelledby="business-chart-heading">
        <div class="business-chart-header">
            <div>
                <h3 id="business-chart-heading">Grafik bisnis</h3>
                <p>{{ $chartMetricLabel }} · {{ $chartPeriodLabel }} · Data {{ $chartIntervalLabel }}</p>
            </div>
            <div class="business-chart-types" role="group" aria-label="Jenis grafik">
                <button class="business-chart-type" type="button" data-chart-mode="line" aria-pressed="true">Garis</button>
                <button class="business-chart-type" type="button" data-chart-mode="bar" aria-pressed="false">Batang</button>
            </div>
        </div>

        <form class="business-chart-filter" method="GET" action="{{ route('admin.dashboard') }}">
            <label class="business-chart-field">Data yang ditampilkan
                <select class="form-control admin-input" name="metric">
                    @foreach ($chartMetrics as $value => $label)
                        <option value="{{ $value }}" @selected($chartMetric === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="business-chart-field">Periode
                <select class="form-control admin-input" name="period">
                    <option value="7" @selected($chartPeriod === '7')>7 hari terakhir</option>
                    <option value="30" @selected($chartPeriod === '30')>30 hari terakhir</option>
                    <option value="90" @selected($chartPeriod === '90')>90 hari terakhir</option>
                    <option value="365" @selected($chartPeriod === '365')>365 hari terakhir</option>
                    <option value="custom" @selected($chartPeriod === 'custom')>Rentang khusus</option>
                </select>
            </label>
            <label class="business-chart-field">Dari tanggal
                <input class="form-control admin-input" type="date" name="start_date" value="{{ $chartStartDate }}" max="{{ today()->toDateString() }}">
            </label>
            <label class="business-chart-field">Sampai tanggal
                <input class="form-control admin-input" type="date" name="end_date" value="{{ $chartEndDate }}" max="{{ today()->toDateString() }}">
            </label>
            <div class="business-chart-actions">
                <button class="btn btn-primary" type="submit">Terapkan</button>
                <a class="btn btn-subtle-neutral" href="{{ route('admin.dashboard') }}">Reset</a>
            </div>
        </form>

        <div class="business-chart-content">
            <div class="business-chart-toolbar">
                <p class="business-chart-note">Ringkasan {{ $chartMetricLabel }} secara {{ $chartIntervalLabel }}.</p>
            </div>
            <svg class="business-chart-plot" data-business-chart role="img" aria-label="Grafik {{ $chartMetricLabel }} untuk {{ $chartPeriodLabel }}" viewBox="0 0 960 360" preserveAspectRatio="xMidYMid meet"></svg>
            <p class="business-chart-empty" data-chart-empty hidden>Belum ada data pada periode yang dipilih.</p>
        </div>
    </section>

    <script>
        (() => {
            const chart = document.querySelector('[data-business-chart]');
            const chartData = {{ Js::from($chartData) }};
            const metric = {{ Js::from($chartMetric) }};
            const metricLabel = {{ Js::from($chartMetricLabel) }};
            const chartButtons = document.querySelectorAll('[data-chart-mode]');
            const emptyMessage = document.querySelector('[data-chart-empty]');
            const svgNamespace = 'http://www.w3.org/2000/svg';
            const dimensions = { width: 960, height: 360, left: 86, right: 24, top: 20, bottom: 52 };
            const values = chartData.map((point) => point.value);
            let chartMode = 'line';

            const appendSvg = (parent, tag, attributes, text) => {
                const element = document.createElementNS(svgNamespace, tag);
                Object.entries(attributes).forEach(([name, value]) => element.setAttribute(name, value));
                if (text !== undefined) element.textContent = text;
                parent.appendChild(element);
                return element;
            };

            const compactNumber = (value) => {
                const number = new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 }).format(value);
                return metric === 'revenue' ? `Rp ${number}` : number;
            };

            const fullNumber = (value) => metric === 'revenue'
                ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value)
                : new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);

            const renderChart = () => {
                chart.replaceChildren();

                const plotWidth = dimensions.width - dimensions.left - dimensions.right;
                const plotHeight = dimensions.height - dimensions.top - dimensions.bottom;
                const maximum = Math.max(4, Math.ceil(Math.max(...values, 0) / 4) * 4);
                const xFor = (index) => dimensions.left + (chartMode === 'bar'
                    ? plotWidth * (index + 0.5) / chartData.length
                    : plotWidth * (chartData.length === 1 ? 0.5 : index / (chartData.length - 1)));
                const yFor = (value) => dimensions.top + plotHeight * (1 - value / maximum);

                for (let tick = 0; tick <= 4; tick += 1) {
                    const value = maximum * tick / 4;
                    const y = yFor(value);
                    appendSvg(chart, 'line', {
                        x1: dimensions.left,
                        x2: dimensions.width - dimensions.right,
                        y1: y,
                        y2: y,
                        stroke: 'rgba(169,187,236,.16)',
                        'stroke-dasharray': tick === 0 ? '0' : '4 6',
                    });
                    appendSvg(chart, 'text', {
                        x: dimensions.left - 12,
                        y: y + 4,
                        fill: '#94a3c8',
                        'font-size': '11',
                        'text-anchor': 'end',
                    }, compactNumber(value));
                }

                if (chartMode === 'bar') {
                    const slotWidth = plotWidth / chartData.length;
                    const barWidth = Math.max(2, slotWidth * 0.62);
                    chartData.forEach((point, index) => {
                        const bar = appendSvg(chart, 'rect', {
                            x: xFor(index) - barWidth / 2,
                            y: yFor(point.value),
                            width: barWidth,
                            height: Math.max(0, dimensions.top + plotHeight - yFor(point.value)),
                            rx: Math.min(5, barWidth / 2),
                            fill: '#cb3cff',
                            opacity: '0.82',
                        });
                        appendSvg(bar, 'title', {}, `${point.label}: ${fullNumber(point.value)}`);
                    });
                } else {
                    const path = chartData.map((point, index) => `${index === 0 ? 'M' : 'L'} ${xFor(index)} ${yFor(point.value)}`).join(' ');
                    appendSvg(chart, 'path', {
                        d: path,
                        fill: 'none',
                        stroke: '#cb3cff',
                        'stroke-width': '3',
                        'stroke-linecap': 'round',
                        'stroke-linejoin': 'round',
                        'vector-effect': 'non-scaling-stroke',
                    });
                    chartData.forEach((point, index) => {
                        const marker = appendSvg(chart, 'circle', {
                            cx: xFor(index),
                            cy: yFor(point.value),
                            r: chartData.length > 60 ? 2 : 3.5,
                            fill: '#00c2ff',
                            stroke: '#080f25',
                            'stroke-width': '2',
                        });
                        appendSvg(marker, 'title', {}, `${point.label}: ${fullNumber(point.value)}`);
                    });
                }

                const labelCount = Math.min(7, chartData.length);
                const labelIndexes = new Set(Array.from({ length: labelCount }, (_, index) =>
                    Math.round(index * (chartData.length - 1) / Math.max(1, labelCount - 1))));
                labelIndexes.forEach((index) => {
                    const x = xFor(index);
                    appendSvg(chart, 'text', {
                        x,
                        y: dimensions.height - 18,
                        fill: '#94a3c8',
                        'font-size': '11',
                        'text-anchor': index === 0 ? 'start' : (index === chartData.length - 1 ? 'end' : 'middle'),
                    }, chartData[index].label);
                });

                chart.setAttribute('aria-label', `Grafik ${metricLabel} ${chartMode === 'line' ? 'garis' : 'batang'}`);
                emptyMessage.hidden = values.every((value) => value === 0);
                chartButtons.forEach((button) => {
                    button.setAttribute('aria-pressed', String(button.dataset.chartMode === chartMode));
                });
            };

            chartButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    chartMode = button.dataset.chartMode;
                    renderChart();
                });
            });

            renderChart();
        })();
    </script>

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
