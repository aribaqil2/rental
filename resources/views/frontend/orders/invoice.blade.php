<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Invoice {{ $order->booking_code }}</title>
<style>body{font-family:Arial,sans-serif;margin:40px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}.right{text-align:right}@media print{button{display:none}}</style></head>
<body>
<h1>{{ $rentalSettings['name'] }}</h1>
@if($rentalSettings['address'])<p>{{ $rentalSettings['address'] }}</p>@endif
@if($rentalSettings['phone'] || $rentalSettings['whatsapp'])<p>{{ $rentalSettings['phone'] }} {{ $rentalSettings['whatsapp'] }}</p>@endif
<p>Invoice Booking {{ $order->booking_code }}</p><hr>
<p>Penyewa: {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
Mobil: {{ $order->car?->nama_mobil }}<br>
Ambil: {{ $order->pickup_at?->format('d-m-Y H:i') }} &mdash; Kembali: {{ $order->return_at?->format('d-m-Y H:i') }}<br>
Status: {{ $order->statusLabel() }}</p>
<table><tr><th>Item</th><th class="right">Jumlah</th></tr>
<tr><td>Sewa {{ $order->duration_days }} hari x Rp{{ number_format($order->price_per_day, 0, ',', '.') }}</td><td class="right">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
<tr><td>Deposit</td><td class="right">Rp{{ number_format($order->deposit, 0, ',', '.') }}</td></tr>
<tr><td>Denda keterlambatan</td><td class="right">Rp{{ number_format($order->late_fee, 0, ',', '.') }}</td></tr>
<tr><td><strong>Total</strong></td><td class="right"><strong>Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</strong></td></tr>
<tr><td>Sudah dibayar</td><td class="right">Rp{{ number_format($order->paidAmount(), 0, ',', '.') }}</td></tr>
<tr><td>Sisa bayar</td><td class="right">Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}</td></tr>
<tr><td>Deposit dikembalikan</td><td class="right">Rp{{ number_format($order->deposit_refunded, 0, ',', '.') }}</td></tr>
</table><br><button onclick="window.print()">Cetak</button>
</body></html>
