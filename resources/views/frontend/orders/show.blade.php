@extends('layouts.frontend')
@section('content')
<section class="py-5"><div class="container">
<h2>Booking {{ $order->booking_code }}</h2>
@if(session('message'))<div class="alert alert-success">{{ session('message') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="card mb-4"><div class="card-body">
<p><strong>Mobil:</strong> {{ $order->car?->nama_mobil }}<br>
<strong>Status:</strong> {{ $order->statusLabel() }}<br>
<strong>Ambil:</strong> {{ $order->pickup_at?->format('d-m-Y H:i') }}<br>
<strong>Kembali:</strong> {{ $order->return_at?->format('d-m-Y H:i') }} ({{ $order->duration_days }} hari)<br>
<strong>Subtotal:</strong> Rp{{ number_format($order->subtotal, 0, ',', '.') }}<br>
<strong>Deposit:</strong> Rp{{ number_format($order->deposit, 0, ',', '.') }}<br>
<strong>Denda:</strong> Rp{{ number_format($order->late_fee, 0, ',', '.') }}<br>
<strong>Total:</strong> Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}<br>
<strong>Sudah dibayar:</strong> Rp{{ number_format($order->paidAmount(), 0, ',', '.') }}<br>
<strong>Sisa:</strong> Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}</p>
<a class="btn btn-outline-secondary" href="{{ route('orders.invoice', $order) }}" target="_blank">Cetak Invoice</a>
@if($order->status === 'pending')
<form method="POST" action="{{ route('orders.cancel', $order) }}" class="d-inline">@csrf<button class="btn btn-danger">Batalkan Booking</button></form>
@endif
</div></div>
@if($order->status === 'ongoing')
<div class="card mb-4"><div class="card-body">
<h4>Posisi Mobil Anda</h4>
@if($lokasiMobil)
<p class="text-muted">{{ $lokasiMobil->isOnline() ? 'Online' : 'Offline' }} · {{ $lokasiMobil->speed ?? 0 }} km/jam · terakhir {{ $lokasiMobil->recorded_at->diffForHumans() }}</p>
<div id="peta-mobil" style="height:320px"></div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const petaMobil = L.map('peta-mobil').setView([{{ $lokasiMobil->latitude }}, {{ $lokasiMobil->longitude }}], 15);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'}).addTo(petaMobil);
L.marker([{{ $lokasiMobil->latitude }}, {{ $lokasiMobil->longitude }}]).addTo(petaMobil)
    .bindPopup('{{ $order->car?->nama_mobil }}').openPopup();
</script>
@else
<p class="text-muted mb-0">Posisi mobil belum tersedia. GPS tracker/HP driver belum mengirim data.</p>
@endif
</div></div>
@endif
<div class="card mb-4"><div class="card-body">
<h4>Instruksi Pembayaran</h4>
<p>Transfer ke {{ $rentalSettings['bank_name'] }} {{ $rentalSettings['bank_account'] ?: '(nomor rekening belum diatur admin)' }} a.n. {{ $rentalSettings['bank_holder'] ?: $rentalSettings['name'] }}, lalu unggah bukti di bawah. Atau bayar QRIS/Midtrans.</p>
<form method="POST" action="{{ route('orders.paymentProof', $order) }}" enctype="multipart/form-data" class="row g-3">
@csrf
<div class="col-md-4"><label class="form-label">Metode</label><select name="method" class="form-select"><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="tunai">Tunai</option></select></div>
<div class="col-md-4"><label class="form-label">Jumlah</label><input type="number" name="amount" class="form-control" value="{{ $order->remainingAmount() }}" min="1" required></div>
<div class="col-md-4"><label class="form-label">Bukti pembayaran</label><input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required></div>
<div class="col-12"><button class="btn btn-primary">Unggah Bukti</button></div>
</form>
<form method="POST" action="{{ route('orders.payMidtrans', $order) }}" class="mt-3">@csrf<button class="btn btn-success">Bayar QRIS / Midtrans{{ config('rental.midtrans.server_key') ? '' : ' (simulasi)' }}</button></form>
</div></div>
<h4>Riwayat Pembayaran</h4>
<table class="table"><thead><tr><th>Metode</th><th>Jumlah</th><th>Status</th><th>Waktu</th></tr></thead><tbody>
@forelse($order->payments as $payment)
<tr><td>{{ strtoupper($payment->method) }}</td><td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td><td>{{ $payment->status }}</td><td>{{ $payment->paid_at?->format('d-m-Y H:i') ?? $payment->created_at->format('d-m-Y H:i') }}</td></tr>
@empty<tr><td colspan="4">Belum ada pembayaran.</td></tr>@endforelse
</tbody></table>
</div></section>
@endsection
