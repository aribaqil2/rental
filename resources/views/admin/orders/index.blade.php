@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header"><h3 class="mb-0">Daftar Booking</h3></div><div class="card-body">
<form method="GET" class="form-inline mb-3">
<select name="status" class="form-control mr-2">
<option value="">Semua status</option>
@foreach(['pending','confirmed','ongoing','completed','cancelled','rejected'] as $status)
<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
@endforeach</select><button class="btn btn-primary">Filter</button></form>
<div class="table-responsive"><table class="table">
<thead><tr><th>Kode</th><th>Penyewa</th><th>Mobil</th><th>Ambil</th><th>Kembali</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($orders as $order)
<tr><td>{{ $order->booking_code }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->car?->nama_mobil }}</td>
<td>{{ $order->pickup_at?->format('d-m-Y H:i') }}</td><td>{{ $order->return_at?->format('d-m-Y H:i') }}</td>
<td>Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</td><td><span class="badge badge-status badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
<td><a class="btn btn-sm btn-primary" href="{{ route('admin.orders.show', $order) }}">Detail</a></td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">Belum ada booking pada filter ini.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}
</div></div>
@endsection
