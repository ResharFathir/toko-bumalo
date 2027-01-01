@extends('admin.layouts.app')
@section('title',$title)
@section('heading',$title)
@section('content')
@php($rupiah = fn($n) => 'Rp '.number_format($n,0,',','.'))
<section class="ops">
@if(session('recovery_code'))<label>Kode sekali pakai<input readonly onclick="this.select()" value="{{ session('recovery_code') }}"></label>@endif
@if($errors->any())<p class="notice">{{ $errors->first() }}</p>@endif
@if($page==='laporan')
    <form class="tools">
        <label>Mulai<input name="from" type="date" value="{{ $from }}" required></label>
        <label>Sampai<input name="to" type="date" value="{{ $to }}" required></label>
        <button>Tampilkan</button>
        <button name="csv" value="1">Unduh CSV</button>
        <button type="button" onclick="window.print()">Cetak / PDF</button>
    </form>
    <h2>Bumalo.id · {{ $from }} — {{ $to }}</h2>
    <p>Pesanan selesai dan lunas berdasarkan tanggal pemesanan. Refund tidak dihitung.</p>
    <div class="metrics">
        @foreach(['Pesanan'=>$rows->count(),'Penjualan bersih'=>$rupiah($total-$shipping),'Ongkir'=>$rupiah($shipping),'Potongan'=>$rupiah($discount),'Total diterima'=>$rupiah($total)] as $label=>$value)
            <div>{{ $label }}<strong>{{ $value }}</strong></div>
        @endforeach
    </div>
    <div class="admin-table-wrap">
        <table><thead><tr><th>Tanggal</th><th>Pesanan</th><th>Subtotal</th><th>Diskon</th><th>Ongkir</th><th>Retur</th><th>Total bersih</th></tr></thead>
        <tbody>
        @forelse($rows as $o)
            <tr><td>{{ $o->created_at->format('d/m/Y') }}</td><td><a href="{{ route('invoice',$o) }}">{{ $o->order_number }}</a></td>
            @foreach([$o->subtotal,$o->discount_amount,$o->shipping_cost,$o->return_status==='Selesai'?$o->return_amount:0,$o->netTotal()] as $number)<td>{{ $rupiah($number) }}</td>@endforeach</tr>
        @empty
            <tr><td colspan="7">Belum ada penjualan pada periode ini.</td></tr>
        @endforelse
        </tbody></table>
    </div>
@elseif($page==='pengaturan')
    <form method="post" action="{{ route('admin.settings') }}" class="ops-settings">
        @csrf
        <h2>Pengiriman & pembayaran</h2>
        <p>Perubahan berlaku untuk checkout berikutnya.</p>
        @foreach(['bank'=>'Rekening toko','local'=>'Kurir lokal (Rp)','regular'=>'Reguler (Rp)','hours'=>'Batas pembayaran (1–168 jam)'] as $key=>$label)
            <label>{{ $label }}<input name="{{ $key }}" type="{{ $key==='bank'?'text':'number' }}" required value="{{ old($key,$settings->$key) }}"></label>
        @endforeach
        <label>Tarif reguler per awalan kode pos
            <textarea name="shipping_zones" rows="5" class="admin-textarea" placeholder="28=20000">{{ old('shipping_zones',collect(json_decode($settings->shipping_zones ?? '{}',true))->map(fn ($price,$code)=>"$code=$price")->implode("\n")) }}</textarea>
        </label>
        <small>Contoh 28=20000. Satu tarif per baris. Awalan paling spesifik diutamakan. Wilayah lainnya mengikuti tarif reguler.</small>
        <button>Simpan pengaturan</button>
    </form>
@else
    @if($page==='stok')
        <h2>{{ $low }} produk tersisa ≤ 5 pasang</h2>
        <p>Urutan dari stok paling sedikit. Tambahkan kategori atau merek melalui formulir produk.</p>
        <details><summary>Ubah nama kategori / merek di semua produk</summary>
        @foreach($lists as $key=>$values)
            <form method="post" class="tools" action="{{ route('admin.rename') }}" onsubmit="return confirm('Terapkan ke semua produk terkait?')">
                @csrf
                <input type="hidden" name="field" value="{{ $key }}">
                <label>{{ $key==='brand'?'Merek':'Kategori' }}
                <select name="old">@foreach($values as $v)<option>{{ $v }}</option>@endforeach</select></label>
                <input name="new" placeholder="Nama baru" required maxlength="80"><button>Ubah nama</button>
            </form>
        @endforeach
        </details>
    @endif
    <form class="tools"><input type="search" name="q" placeholder="Cari di {{ strtolower($title) }}" value="{{ request('q') }}"><button>Cari</button><a href="{{ route('admin.ops',$page) }}">Reset</a></form>
    <p>{{ $rows->total() }} hasil</p>
    @forelse($rows as $r)
        <article>
        @switch($page)
            @case('pelanggan')
                <div><b>{{ $r->name }}</b> · {{ $r->email }}<br>{{ $r->orders_count }} pesanan · {{ $r->blocked?'Nonaktif':'Aktif' }}</div>
                @unless($r->blocked)
                    <form method="post" action="{{ route('admin.recovery',$r) }}">@csrf<button>Buat kode pemulihan</button></form>
                @endunless
                <form method="post" action="{{ route('admin.block',$r) }}" onsubmit="return confirm('Ubah status akun ini?')">@csrf<button>{{ $r->blocked?'Aktifkan':'Nonaktifkan' }}</button></form>
                @break
            @case('stok')
                <img src="{{ $r->imageUrl() }}" class="product-thumb" alt="">
                <div><b>{{ $r->name }}</b>  · {{ $r->stock }} pasang<br>
                @foreach($r->sizeStockOptions() as $size)<small>EU {{ $size['size'] }} ({{ $size['stock'] }}) &nbsp;</small>@endforeach</div>
                <a href="{{ route('admin.products.edit',$r) }}">Edit stok →</a>
                @break
            @case('ulasan')
                <div><b>{{ $r->product?->name }} · {{ $r->rating }}/5</b><br>{{ $r->user?->name }} — {{ $r->comment }}</div>
                <form method="post" action="{{ route('admin.moderate',$r) }}" onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')<button>Hapus</button></form>
                @break
            @case('langganan')
                <b>{{ $r->email }}</b><span>{{ $r->name }} · {{ $r->created_at }}</span>
                @break
            @default
                <div><b>{{ $r->actor }}</b> · {{ $r->created_at }}<br>{{ $r->message }}</div>
                @if($r->order_id)<a href="{{ route('invoice',$r->order_id) }}">Invoice #{{ $r->order_id }}</a>@endif
        @endswitch
        </article>
    @empty
        <p>Belum ada data yang cocok.</p>
    @endforelse
    <div class="admin-pagination">{{ $rows->links() }}</div>
@endif
</section>
@endsection
