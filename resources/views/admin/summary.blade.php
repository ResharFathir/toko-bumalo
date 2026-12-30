@php
    $metrics = [
        ['money','Omzet terkonfirmasi','Rp '.number_format($totalRevenue,0,',','.'),'Semua waktu',route('admin.ops','laporan')],
        ['shopping-cart','Total pesanan',$totalOrderCount,$pendingOrderCount.' menunggu konfirmasi',route('admin.orders.index')],
        ['cube','Produk aktif',$activeProductCount,'Dari '.$productCount.' produk',route('admin.products.index')],
        ['users','Pelanggan',$customerCount,'Kelola akun',route('admin.ops','pelanggan')],
    ];
@endphp
<div class="welcome-row">
    <div>
        <h2>Halo, {{ auth()->user()->name }}</h2>
        <p>{{ now()->locale('id')->translatedFormat('l, j F Y') }} · Ringkasan seluruh toko</p>
    </div>
    <div class="quick-links">
        <a href="{{ route('admin.ops','laporan') }}"><i class="fa fa-file-text-o"></i> Laporan</a>
        <a href="{{ route('admin.products.create') }}"><i class="fa fa-plus"></i> Tambah produk</a>
    </div>
</div>
<section class="overview-stats" aria-label="Angka utama">
    @foreach($metrics as [$icon,$name,$value,$note,$url])
        <a href="{{ $url }}">
            <span><i class="fa fa-{{ $icon }}"></i>{{ $name }}</span>
            <strong>{{ $value }}</strong>
            <small>{{ $note }} <i class="fa fa-angle-right"></i></small>
        </a>
    @endforeach
</section>
