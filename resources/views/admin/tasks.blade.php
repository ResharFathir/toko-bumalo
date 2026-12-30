@php
    $tasks = [
        ['clock-o','Konfirmasi pesanan',$pendingOrderCount,route('admin.orders.index',['status'=>'pending'])],
        ['credit-card','Verifikasi transfer',$proofCount,route('admin.orders.index',['queue'=>'proof'])],
        ['exchange','Pengajuan retur',$returnCount,route('admin.orders.index',['queue'=>'return'])],
        ['undo','Menunggu refund',$refundCount,route('admin.orders.index',['queue'=>'refund'])],
        ['ban','Produk habis',$soldOutCount,route('admin.products.index',['stock'=>'out'])],
        ['exclamation-triangle','Stok 1–5 pasang',$lowStockCount,route('admin.products.index',['stock'=>'low'])],
        ['envelope-o','Pesan belum dibaca',$unreadMessageCount,route('admin.messages.index',['unread'=>1])],
    ];
@endphp
<section class="task-panel">
    <h3>Perlu ditindaklanjuti</h3>
    <p>Pilih baris untuk membuka daftar.</p>
    @foreach($tasks as [$icon,$text,$count,$url])
        <a href="{{ $url }}">
            <i class="fa fa-{{ $icon }}"></i>
            {{ $text }}
            <b class="{{ $count?'attention':'' }}">{{ $count }}</b>
            <i class="fa fa-angle-right"></i>
        </a>
    @endforeach
</section>
