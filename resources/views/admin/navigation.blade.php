@php
    $groups = [
        'Toko' => [
            ['dashboard','th-large','Ringkasan'],
            ['orders','shopping-cart','Pesanan'],
            ['laporan','bar-chart','Laporan penjualan'],
        ],
        'Katalog' => [
            ['products','cube','Produk'],
            ['stok','cubes','Stok & katalog'],
            ['stock-alerts','bell-o','Permintaan stok'],
            ['vouchers','ticket','Voucher'],
            ['banners','picture-o','Banner utama'],
            ['home-slides','star-o','Produk pilihan'],
        ],
        'Pelanggan' => [
            ['pelanggan','users','Akun pelanggan'],
            ['messages','envelope-o','Pesan masuk'],
            ['ulasan','star-o','Ulasan'],
            ['langganan','newspaper-o','Newsletter'],
        ],
        'Sistem' => [
            ['aktivitas','history','Log aktivitas'],
            ['pengaturan','cog','Pengaturan'],
        ],
    ];
@endphp
<nav class="side-links" aria-label="Menu pengelolaan toko">
    @foreach($groups as $group=>$links)
        <p>{{ $group }}</p>
        @foreach($links as [$key,$icon,$label])
            @php
                $operation = isset(\App\Http\Controllers\Admin\OperationsController::PAGES[$key]);
                $url = $operation ? route('admin.ops',$key) : route('admin.'.$key.($key==='dashboard'?'':'.index'));
                $current = $operation ? request()->route('page')===$key : request()->routeIs('admin.'.$key,'admin.'.$key.'.*');
            @endphp
            <a href="{{ $url }}" @if($current) aria-current="page" @endif>
                <i class="fa fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}
            </a>
        @endforeach
    @endforeach
</nav>
