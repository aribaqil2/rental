@extends('layouts.frontend')
@section('title', 'Booking Saya')
@section('content')
<header class="rm-page-head">
  <div class="container">
    <h1 class="h2">Booking Saya</h1>
    <p>Riwayat dan status booking mobil Anda.</p>
  </div>
</header>

<section class="py-5">
  <div class="container">
    @if($orders->isEmpty())
      <div class="rm-empty">
        <div class="rm-empty-icon" aria-hidden="true">🗓️</div>
        <h2 class="h5">Belum ada booking</h2>
        <p class="mb-3">Pilih mobil dari katalog dan buat booking pertama Anda.</p>
        <a href="{{ route('homepage') }}" class="btn btn-primary">Lihat Katalog Mobil</a>
      </div>
    @else
      <div class="card">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr><th>Kode</th><th>Mobil</th><th>Ambil</th><th>Kembali</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
              @foreach($orders as $order)
                <tr>
                  <td class="fw-bold">{{ $order->booking_code }}</td>
                  <td>{{ $order->car?->nama_mobil }}</td>
                  <td>{{ $order->pickup_at?->format('d-m-Y H:i') }}</td>
                  <td>{{ $order->return_at?->format('d-m-Y H:i') }}</td>
                  <td class="text-end fw-bold">Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</td>
                  <td><span class="badge badge-status badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                  <td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('orders.show', $order) }}">Detail</a></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <div class="mt-4">{{ $orders->links() }}</div>
    @endif
  </div>
</section>
@endsection
