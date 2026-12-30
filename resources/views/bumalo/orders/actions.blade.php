<div class="rail no-print">
    <a href="{{ route('invoice',$order) }}">Invoice / PDF</a>
    <form method="post" action="{{ route('member.action',$order) }}">@csrf<button name="action" value="repeat">Beli lagi</button></form>
    @if($order->status==='shipped' && $order->payment_status==='paid')
        <form method="post" action="{{ route('member.action',$order) }}">@csrf<button name="action" value="receive">Pesanan diterima</button></form>
    @endif
    @if($order->status==='completed' && $order->payment_status==='paid' && !$order->return_status)
        <form method="post" action="{{ route('member.action',$order) }}">@csrf<input name="reason" required maxlength="240" placeholder="Alasan retur semua barang"><button name="action" value="return">Ajukan retur</button></form>
    @endif
    @if($order->return_status)<b>Retur {{ $order->return_status }} · {{ $order->return_reason }}</b>@endif
    @if($order->status==='cancelled' && $order->payment_status==='paid')<b>Menunggu konfirmasi refund</b>@endif
</div>
@if($order->due_at && !$order->payment_proof && $order->status==='pending' && $order->payment_status==='pending')
<div class="sheet">
    @if($order->proof_note)<p>Bukti ditolak · {{ $order->proof_note }}</p>@endif
    Waktu pembayaran tersisa <b id="remaining"></b>
    @if($order->payment_method==='demo')
        <form method="post" action="{{ route('member.action',$order) }}">@csrf<button name="action" value="simulate">Simulasikan pembayaran berhasil</button> Tanpa uang asli.</form>
    @endif
    <script>
    (() => {
        const tick = () => {
            const t = Math.max(0, Math.ceil({{ $order->due_at->timestamp }} - Date.now()/1000));
            document.getElementById('remaining').textContent = [Math.floor(t/3600), Math.floor(t/60)%60, t%60].map(v=>String(v).padStart(2,'0')).join(':');
            if (t) setTimeout(tick,1000);
            else document.getElementById('remaining').textContent='Habis. Muat ulang untuk melihat status.';
        };
        tick();
    })();
    </script>
</div>
@endif
