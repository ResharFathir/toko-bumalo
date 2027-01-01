@extends('bumalo.layouts.app')
@section('title','Akun saya | Bumalo.id')
@section('content')
<main class="container studio">
    <small>AKUN SAYA</small>
    <h1>Halo, {{ auth()->user()->name }}.</h1>
    <p>Total belanja selesai &nbsp; <b>Rp {{ number_format($spent,0,',','.') }}</b></p>
    <div class="rail">
        <a href="{{ route('profile.edit') }}">Edit profil</a><a href="{{ route('orders.index') }}">Pesanan saya</a><a href="{{ route('wishlist.index') }}">Favorit</a>
    </div>
    @if(session('status') || $errors->any())<div class="shop-alert">{{ session('status') ?: $errors->first() }}</div>@endif
    <div class="row">
    <section class="col-lg-6">
        @if($alerts->isNotEmpty())
            <h2>Pantauan stok</h2>
            @foreach($alerts as $alert)
                @php($available = $alert->product->availableStockForSize($alert->size))
                <a class="sheet" href="{{ route('products.show',$alert->product) }}">
                    <small>{{ $available>0?'TERSEDIA KEMBALI · '.$available.' PASANG':'MENUNGGU STOK' }}</small><br>
                    {{ $alert->product->name }} · EU {{ $alert->size }} ↗
                </a>
            @endforeach
        @endif
        <h2>Notifikasi pesanan</h2>
        @forelse($events as $event)
            <a class="sheet order-event" href="{{ route('orders.show',$event->order_id) }}">
                <strong>{{ $event->order_number }}</strong>
                <span>{{ \Illuminate\Support\Carbon::parse($event->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                <p>{{ $event->message }}</p>
            </a>
        @empty
            <p>Perubahan status pesanan akan muncul di sini.</p>
        @endforelse
        {{ $events->links() }}
    </section>
    <section class="col-lg-6">
        <h2>Buku alamat</h2>
        @foreach($addresses as $a)
            <form class="sheet" method="post" action="{{ route('address.remove',$a->id) }}">@csrf @method('DELETE')
                <b>{{ $a->label }} · {{ $a->recipient }}</b><p>{{ $a->address }} · {{ $a->phone }}</p>
                <button onclick="return confirm('Hapus alamat ini?')">Hapus</button>
            </form>
        @endforeach
        <form class="sheet" method="post" action="{{ route('address') }}">@csrf
            @foreach(['label'=>'Label (rumah, kos, kampus)','recipient'=>'Nama penerima','phone'=>'Telepon','address'=>'Alamat lengkap'] as $key=>$label)
                <label>{{ $label }}<input name="{{ $key }}" required value="{{ old($key) }}"></label>
            @endforeach
            <button>Tambah alamat</button>
        </form>
    </section>
    </div>
</main>
@endsection
