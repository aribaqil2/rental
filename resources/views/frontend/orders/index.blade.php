@extends('layouts.frontend')
@section('content')
<section class="py-5"><div class="container">
<h2>Booking Saya</h2>
@if(session('message'))<div class="alert alert-success">{{ session('message') }}</div>@endif
<table class="table"><thead><tr><th>Kode</th><th>Mobil</th><th>Ambil</th><th>Kembali</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $order)
<tr><td>{{ $order->booking_code }}</td><td>{{ $order->car?->nama_mobil }}</td>
<td>{{ $order->pickup_at?->format('d-m-Y H:i') }}</td><td>{{ $order->return_at?->format('d-m-Y H:i') }}</td>
<td>Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</td><td>{{ $order->statusLabel() }}</td>
<td><a class="btn btn-sm btn-primary" href="{{ route('orders.show', $order) }}">Detail</a></td></tr>
@empty<tr><td colspan="7">Belum ada booking.</td></tr>@endforelse
</tbody></table>{{ $orders->links() }}
</div></section>
@endsection
