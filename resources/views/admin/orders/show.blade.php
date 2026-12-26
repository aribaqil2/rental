@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header"><h3>Booking {{ $order->booking_code }}</h3></div><div class="card-body">
<p><strong>Penyewa:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
<strong>Alamat:</strong> {{ $order->customer_address }}<br>
<strong>Mobil:</strong> {{ $order->car?->nama_mobil }}<br>
<strong>Ambil:</strong> {{ $order->pickup_at?->format('d-m-Y H:i') }}<br>
<strong>Kembali:</strong> {{ $order->return_at?->format('d-m-Y H:i') }} ({{ $order->duration_days }} hari)<br>
<strong>Status:</strong> <span class="badge badge-status badge-{{ $order->status }}">{{ $order->statusLabel() }}</span><br>
<strong>Subtotal:</strong> Rp{{ number_format($order->subtotal, 0, ',', '.') }} |
<strong>Deposit:</strong> Rp{{ number_format($order->deposit, 0, ',', '.') }} |
<strong>Denda:</strong> Rp{{ number_format($order->late_fee, 0, ',', '.') }} |
<strong>Total:</strong> Rp{{ number_format($order->grandTotal(), 0, ',', '.') }} |
<strong>Dibayar:</strong> Rp{{ number_format($order->paidAmount(), 0, ',', '.') }} |
<strong>Sisa:</strong> Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}<br>
<strong>Deposit dikembalikan:</strong> Rp{{ number_format($order->deposit_refunded, 0, ',', '.') }}</p>
@if($order->ktp_path)<a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.document', [$order, 'ktp']) }}">Unduh KTP</a>@endif
@if($order->sim_path)<a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.document', [$order, 'sim']) }}">Unduh SIM</a>@endif
<div class="mt-3">
@foreach(['pending' => ['confirmed' => 'Konfirmasi', 'rejected' => 'Tolak', 'cancelled' => 'Batalkan'],
          'confirmed' => ['ongoing' => 'Mobil Diambil', 'cancelled' => 'Batalkan'],
          'ongoing' => ['completed' => 'Selesai / Mobil Kembali']] as $from => $actions)
@if($order->status === $from)
@foreach($actions as $status => $label)
<form method="POST" action="{{ route('admin.orders.transition', [$order, $status]) }}" class="d-inline">@csrf
<button class="btn btn-primary">{{ $label }}</button></form>
@endforeach
@endif
@endforeach
</div>
<h4 class="mt-4">Pembayaran</h4>
<table class="table"><thead><tr><th>Metode</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th>Verifikasi</th></tr></thead><tbody>
@forelse($order->payments as $payment)
<tr><td>{{ strtoupper($payment->method) }}</td><td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td><td><span class="badge badge-status {{ $payment->status === 'paid' ? 'badge-completed' : ($payment->status === 'pending' ? 'badge-pending' : 'badge-rejected') }}">{{ ['paid' => 'Lunas', 'pending' => 'Menunggu verifikasi', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'][$payment->status] ?? $payment->status }}</span></td>
<td>@if($payment->proof_path)<a href="{{ route('admin.payments.proof', $payment) }}">Lihat bukti</a>@else - @endif</td>
<td>@if($payment->status === 'pending')
<form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="d-inline">@csrf<input type="hidden" name="paid" value="1"><button class="btn btn-sm btn-success">Lunas</button></form>
<form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="d-inline">@csrf<input type="hidden" name="paid" value="0"><button class="btn btn-sm btn-danger">Gagal</button></form>
@endif</td></tr>
@empty<tr><td colspan="5">Belum ada pembayaran</td></tr>@endforelse
</tbody></table>
</div></div>
@endsection
