<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Invoice {{ $order->booking_code }}</title>
<style>
body{font-family:'Segoe UI',Arial,sans-serif;margin:40px;color:#1c2b3a;max-width:820px}
h1{color:#0e2a47;margin-bottom:4px} .muted{color:#64748b}
.kop{border-bottom:3px solid #1464d2;padding-bottom:14px;margin-bottom:20px}
table{width:100%;border-collapse:collapse;margin-top:16px}
td,th{border-bottom:1px solid #e2e8f0;padding:10px 12px;text-align:left}
th{background:#0e2a47;color:#fff;text-transform:uppercase;font-size:12px;letter-spacing:.06em}
.right{text-align:right} .total td{background:#eef4fc;font-size:17px}
button{background:#1464d2;color:#fff;border:none;border-radius:10px;padding:10px 22px;font-weight:700;cursor:pointer}
@media print{button{display:none}body{margin:16px}}
</style></head>
<body>
<div class="kop"><h1>{{ $rentalSettings['name'] }}</h1>
@if($rentalSettings['address'])<p>{{ $rentalSettings['address'] }}</p>@endif
@if($rentalSettings['phone'] || $rentalSettings['whatsapp'])<p>{{ $rentalSettings['phone'] }} {{ $rentalSettings['whatsapp'] }}</p>@endif
<p class="muted">Invoice Booking <strong>{{ $order->booking_code }}</strong></p></div>
<p>Penyewa: {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
Mobil: {{ $order->car?->nama_mobil }}<br>
Ambil: {{ $order->pickup_at?->format('d-m-Y H:i') }} &mdash; Kembali: {{ $order->return_at?->format('d-m-Y H:i') }}<br>
Status: {{ $order->statusLabel() }}</p>
<table><tr><th>Item</th><th class="right">Jumlah</th></tr>
<tr><td>Sewa {{ $order->duration_days }} hari x Rp{{ number_format($order->price_per_day, 0, ',', '.') }}</td><td class="right">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
<tr><td>Deposit</td><td class="right">Rp{{ number_format($order->deposit, 0, ',', '.') }}</td></tr>
<tr><td>Denda keterlambatan</td><td class="right">Rp{{ number_format($order->late_fee, 0, ',', '.') }}</td></tr>
<tr class="total"><td><strong>Total</strong></td><td class="right"><strong>Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</strong></td></tr>
<tr><td>Sudah dibayar</td><td class="right">Rp{{ number_format($order->paidAmount(), 0, ',', '.') }}</td></tr>
<tr><td>Sisa bayar</td><td class="right">Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}</td></tr>
<tr><td>Deposit dikembalikan</td><td class="right">Rp{{ number_format($order->deposit_refunded, 0, ',', '.') }}</td></tr>
</table><br><button onclick="window.print()">Cetak</button>
</body></html>
