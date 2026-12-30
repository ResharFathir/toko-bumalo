@extends('admin.layouts.app')

@section('title', 'Dashboard admin')
@section('heading', 'Ringkasan toko')

@section('content')
    @if ($errors->any())
        <div class="dash-error" role="alert">{{ $errors->first() }}</div>
    @endif
    @include('admin.summary')
    <div class="work-grid">
        @include('admin.tasks')
    <section class="business-chart-section" aria-labelledby="business-chart-heading">
        <div class="business-chart-header">
            <div>
                <h3 id="business-chart-heading">Tren toko</h3>
                <p>{{ $chartMetricLabel }} · {{ $chartPeriodLabel }} · Data {{ $chartIntervalLabel }}</p>
            </div>
            <div class="business-chart-types" role="group" aria-label="Jenis grafik">
                <button class="business-chart-type" type="button" data-chart-mode="line" aria-pressed="true">Garis</button>
                <button class="business-chart-type" type="button" data-chart-mode="bar" aria-pressed="false">Batang</button>
            </div>
        </div>

        <form class="business-chart-filter" method="GET" action="{{ route('admin.dashboard') }}">
            <label class="business-chart-field">Tampilkan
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
            <label class="business-chart-field custom-range">Dari tanggal
                <input class="form-control admin-input" type="date" name="start_date" value="{{ $chartStartDate }}" max="{{ today()->toDateString() }}">
            </label>
            <label class="business-chart-field custom-range">Sampai tanggal
                <input class="form-control admin-input" type="date" name="end_date" value="{{ $chartEndDate }}" max="{{ today()->toDateString() }}">
            </label>
            <div class="business-chart-actions">
                <button class="btn btn-primary" type="submit">Terapkan</button>
                <a class="btn btn-subtle-neutral" href="{{ route('admin.dashboard') }}">Reset</a>
            </div>
        </form>

        <div class="business-chart-content">
            <div class="business-chart-toolbar">
                <p class="business-chart-note">Total periode ini &nbsp; <strong>{{ $chartMetric==='revenue'?'Rp ':'' }}{{ number_format(array_sum(array_column($chartData,'value')),0,',','.') }}</strong></p>
            </div>
            <svg class="business-chart-plot" data-business-chart role="img" aria-label="Grafik {{ $chartMetricLabel }} untuk {{ $chartPeriodLabel }}" viewBox="0 0 960 360" preserveAspectRatio="xMidYMid meet"></svg>
            <p class="business-chart-empty" data-chart-empty hidden>Belum ada data untuk periode ini. Coba pilih periode lain.</p>
        </div>
    </section>

</div>
    <script>
        (() => {
            const period = document.querySelector('[name="period"]');
            const syncDates = () => document.querySelectorAll('.custom-range').forEach(field => {
                field.hidden = period.value !== 'custom';
                field.querySelector('input').disabled = field.hidden;
            });
            period.addEventListener('change',syncDates);
            syncDates();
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
                        stroke: '#344361',
                        'stroke-dasharray': tick === 0 ? '0' : '4 6',
                    });
                    appendSvg(chart, 'text', {
                        x: dimensions.left - 12,
                        y: y + 4,
                        fill: '#b8c9e6',
                        'font-size': '16',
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
                            fill: '#739dff',
                            opacity: '0.82',
                        });
                        appendSvg(bar, 'title', {}, `${point.label}: ${fullNumber(point.value)}`);
                    });
                } else {
                    const path = chartData.map((point, index) => `${index === 0 ? 'M' : 'L'} ${xFor(index)} ${yFor(point.value)}`).join(' ');
                    appendSvg(chart, 'path', {
                        d: path,
                        fill: 'none',
                        stroke: '#739dff',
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
                            fill: '#739dff',
                            stroke: '#131e35',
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
                        fill: '#b8c9e6',
                        'font-size': '16',
                        'text-anchor': index === 0 ? 'start' : (index === chartData.length - 1 ? 'end' : 'middle'),
                    }, chartData[index].label);
                });

                chart.setAttribute('aria-label', `Grafik ${metricLabel} ${chartMode === 'line' ? 'garis' : 'batang'}`);
                emptyMessage.hidden = values.some(value => value > 0);
                chart.style.display = emptyMessage.hidden ? 'block' : 'none';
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
                            <td><a href="{{ route('admin.orders.index',['q'=>$order->order_number]) }}"><strong>{{ $order->order_number }}</strong></a></td>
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
            <div><h3>Stok terendah</h3><p>Lima produk dengan stok paling sedikit</p></div>
            <a href="{{ route('admin.ops','stok') }}" class="text-sm text-primary no-underline">Lihat semua stok →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Nama produk</th><th>Brand</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td><a class="dash-thumb" href="{{ route('admin.products.edit',$product) }}"><img src="{{ $product->imageUrl() }}" alt=""><span>{{ $product->name }}@if($product->isReferencePhoto())<small>Foto referensi</small>@endif</span></a></td><td>{{ $product->brand }}</td><td>{{ $product->category }}</td>
                            <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td><td><span class="block">{{ $product->stock }}</span></td>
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
