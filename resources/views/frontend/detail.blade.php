@extends('layouts.frontend')

@section('title', $car->nama_mobil . ' — ' . ($rentalSettings['name'] ?? 'Rental Mobil'))

@section('content')
<header class="rm-page-head">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color:#8fb0d4">
        <li class="breadcrumb-item"><a href="{{ route('homepage') }}" class="text-white-50">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{ $car->nama_mobil }}</li>
      </ol>
    </nav>
    <h1>{{ $car->nama_mobil }}</h1>
    <p>{{ ucfirst($car->transmisi) }} &middot; {{ $car->jumlah_kursi }} kursi &middot; {{ $car->bahan_bakar }}</p>
  </div>
</header>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card mb-4">
          <img class="rm-detail-photo" src="{{ Storage::url($car->gambar) }}" onerror="this.onerror=null;this.src='{{ asset('img/s-1.png') }}'" alt="Foto {{ $car->nama_mobil }}">
          <div class="card-body p-4">
            <h2 class="h5">Deskripsi</h2>
            <p class="mb-4">{{ $car->deskripsi ?: 'Mobil terawat, bersih, dan siap digunakan untuk perjalanan dalam maupun luar kota.' }}</p>
            <h2 class="h5">Fasilitas</h2>
            <ul class="rm-facility mb-0">
              <li class="{{ $car->ac ? 'on' : 'off' }}">{{ $car->ac ? '✓' : '✕' }} AC</li>
              <li class="{{ $car->audio ? 'on' : 'off' }}">{{ $car->audio ? '✓' : '✕' }} Audio</li>
              <li class="{{ $car->charger ? 'on' : 'off' }}">{{ $car->charger ? '✓' : '✕' }} Charger</li>
              <li class="{{ $car->p3k ? 'on' : 'off' }}">{{ $car->p3k ? '✓' : '✕' }} P3K</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card rm-booking-panel">
          <div class="card-body p-4">
            <span class="badge badge-status {{ $car->status === 'tersedia' ? 'badge-tersedia' : 'badge-tidak-tersedia' }}">{{ ucfirst($car->status) }}</span>
            <div class="rm-price mt-3" style="font-size:1.6rem">Rp{{ number_format($car->harga_sewa, 0, ',', '.') }}<small> / hari</small></div>

            <div class="mt-3">
              <div class="rm-summary-row"><span class="text-muted">Bahan bakar</span><strong>{{ $car->bahan_bakar }}</strong></div>
              <div class="rm-summary-row"><span class="text-muted">Jumlah kursi</span><strong>{{ $car->jumlah_kursi }}</strong></div>
              <div class="rm-summary-row"><span class="text-muted">Transmisi</span><strong>{{ ucfirst($car->transmisi) }}</strong></div>
              <div class="rm-summary-row"><span class="text-muted">Deposit</span><strong>Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }}</strong></div>
              <div class="rm-summary-row"><span class="text-muted">Denda keterlambatan</span><strong>Rp{{ number_format((int) $rentalSettings['late_fee_per_day'], 0, ',', '.') }}/hari</strong></div>
            </div>

            @if($car->status === 'tersedia')
              <a class="btn btn-primary w-100 btn-lg mt-4" href="{{ route('orders.create', $car) }}">
                <i class="fas fa-calendar-check me-2" aria-hidden="true"></i>Booking Mobil
              </a>
              <p class="text-muted small text-center mt-2 mb-0">Konfirmasi admin setelah booking dibuat.</p>
            @else
              <button class="btn btn-secondary w-100 btn-lg mt-4" disabled>Sedang Tidak Tersedia</button>
              <a class="btn btn-outline-primary w-100 mt-2" href="{{ route('homepage') }}">Lihat Mobil Lain</a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
