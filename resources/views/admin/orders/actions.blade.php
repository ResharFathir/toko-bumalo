<div class="ops">
    <a href="{{ route('invoice',$order) }}">Invoice / PDF ↗</a>
    @if($order->return_status)<p>Retur {{ $order->return_status }} · {{ $order->return_reason }}
        @foreach($order->items->where('return_qty','>',0) as $item)
            <br>{{ $item->product_name }} · EU {{ $item->size }} × {{ $item->return_qty }}
        @endforeach
        @if($order->return_amount>0)<br>Nominal retur Rp {{ number_format($order->return_amount,0,',','.') }}@endif</p>@endif
    @if($order->payment_proof && $order->payment_status==='pending' && $order->status==='pending')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<input name="note" placeholder="Alasan penolakan" required maxlength="200"><button name="action" value="reject">Tolak bukti</button></form>
    @elseif($order->return_status==='Diajukan')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<input name="note" maxlength="200" placeholder="Alasan jika ditolak"><button name="action" value="deny">Tolak retur</button>
        <button name="action" value="accept" onclick="return confirm('Barang yang diajukan sudah diterima dan dana sudah dikembalikan?')">Konfirmasi retur & refund</button></form>
    @elseif($order->status==='cancelled' && $order->payment_status==='paid')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<button name="action" value="refund" onclick="return confirm('Refund sudah selesai?')">Konfirmasi refund</button></form>
    @endif
</div>
