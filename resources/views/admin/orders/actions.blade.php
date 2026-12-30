<div class="ops">
    <a href="{{ route('invoice',$order) }}">Invoice / PDF ↗</a>
    @if($order->return_status)<p>Retur {{ $order->return_status }} · {{ $order->return_reason }}</p>@endif
    @if($order->payment_proof && $order->payment_status==='pending' && $order->status==='pending')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<input name="note" placeholder="Alasan penolakan" required maxlength="200"><button name="action" value="reject">Tolak bukti</button></form>
    @elseif($order->return_status==='Diajukan')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<input name="note" maxlength="200" placeholder="Alasan jika ditolak"><button name="action" value="deny">Tolak retur</button>
        <button name="action" value="accept" onclick="return confirm('Semua barang diterima kembali dan refund selesai?')">Konfirmasi retur & refund</button></form>
    @elseif($order->status==='cancelled' && $order->payment_status==='paid')
        <form method="post" action="{{ route('admin.resolve',$order) }}">@csrf<button name="action" value="refund" onclick="return confirm('Refund sudah selesai?')">Konfirmasi refund</button></form>
    @endif
</div>
