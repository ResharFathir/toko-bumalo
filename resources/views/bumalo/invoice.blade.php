<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Invoice {{ $order->order_number }}</title>
<style>body{font:15px/1.6 'Segoe UI',sans-serif;color:#101828;margin:5% auto;padding:20px;max-width:780px;overflow-wrap:anywhere}table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #ddd;text-align:right;padding:10px 3px}td:first-child,th:first-child{text-align:left}h1{color:#244adf}footer{text-align:right}button{padding:12px;border:none;background:#173acd;color:white;border-radius:8px;cursor:pointer}@media print{button{display:none}tr,footer{break-inside:avoid}}</style></head><body>
@php($rp=fn($v)=>'Rp '.number_format($v,0,',','.'))
<button onclick="window.print()">Cetak / Simpan PDF</button>
<h1>Bumalo.id</h1>
<h2>Invoice · {{ $order->order_number }}</h2>
{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $order->statusLabel() }} · {{ $order->paymentStatusLabel() }}
<p><b>{{ $order->customer_name }}</b><br>{{ $order->phone }}<br>{{ $order->address }}</p>
<table><thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Total</th></tr></thead><tbody>
@foreach($order->items as $item)
<tr><td>{{ $item->product_name }} · EU {{ $item->size }}</td><td>{{ $item->quantity }}</td><td>{{ $rp($item->unit_price) }}</td><td>{{ $rp($item->line_total) }}</td></tr>
@endforeach
</tbody></table>
<footer><p>Subtotal {{ $rp($order->subtotal) }}<br>Diskon {{ $order->voucher_code }} − {{ $rp($order->discount_amount) }}<br>Ongkir {{ $rp($order->shipping_cost) }}</p>
<h2>Total {{ $rp($order->grandTotal()) }}</h2></footer>
@if($order->return_status==='Selesai')<p>Refund {{ $rp($order->return_amount) }} · Total bersih {{ $rp($order->netTotal()) }}</p>@endif
@if(config('services.store_demo') || $order->payment_method==='demo')<small>Simulasi toko lokal · Dokumen latihan, tidak berlaku sebagai bukti pembayaran.</small>@endif
</body></html>
