@extends('layouts.frontend')

@section('title', ($rentalSettings['name'] ?? 'Rental Mobil') . ' — Sewa Mobil Mudah')

@section('content')
<header class="rm-hero">
  <div class="container position-relative" style="z-index:1">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1>Sewa mobil jadi mudah, aman, dan terpantau.</h1>
        <p class="rm-hero-sub mt-3">Pilih mobil, booking online, bayar dengan transfer atau QRIS, lalu pantau posisi unit selama masa sewa langsung dari halaman booking Anda.</p>
        <div class="rm-hero-points">
          <span class="rm-hero-point"><strong>{{ $cars->where('status', 'tersedia')->count() }}</strong> mobil tersedia</span>
          <span class="rm-hero-point">Booking online 24 jam</span>
          <span class="rm-hero-point">Tracking GPS unit</span>
          @if(!empty($rentalSettings['operating_hours']))
            <span class="rm-hero-point">Jam operasional: {{ $rentalSettings['operating_hours'] }}</span>
          @endif
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <img src="{{ asset('img/s-1.png') }}" alt="Armada mobil rental" class="img-fluid" style="border-radius:18px;box-shadow:0 20px 44px rgba(0,0,0,.35);aspect-ratio:16/10;object-fit:cover;width:100%">
      </div>
    </div>
  </div>
</header>

<section class="pb-5">
  <div class="container">
    <div class="rm-filter-card">
      <form method="GET" class="row g-3 align-items-end" aria-label="Filter katalog mobil">
        <div class="col-6 col-md-3">
          <label class="form-label" for="filter-status">Status</label>
          <select id="filter-status" name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="tersedia" @selected(($filters['status'] ?? null) === 'tersedia')>Tersedia</option>
            <option value="tidak tersedia" @selected(($filters['status'] ?? null) === 'tidak tersedia')>Tidak tersedia</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label" for="filter-transmisi">Transmisi</label>
          <select id="filter-transmisi" name="transmisi" class="form-select">
            <option value="">Semua transmisi</option>
            <option value="manual" @selected(($filters['transmisi'] ?? null) === 'manual')>Manual</option>
            <option value="otomatis" @selected(($filters['transmisi'] ?? null) === 'otomatis')>Otomatis</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label" for="filter-kursi">Min. kursi</label>
          <input id="filter-kursi" type="number" min="1" max="60" name="kursi" class="form-control" placeholder="cth. 7" value="{{ $filters['kursi'] ?? '' }}">
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label" for="filter-urut">Urutkan</label>
          <select id="filter-urut" name="urut" class="form-select">
            <option value="">Terbaru</option>
            <option value="termurah" @selected(($filters['urut'] ?? null) === 'termurah')>Harga termurah</option>
            <option value="termahal" @selected(($filters['urut'] ?? null) === 'termahal')>Harga termahal</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-fill"><i class="fas fa-filter me-1" aria-hidden="true"></i>Filter</button>
          @if(array_filter($filters ?? []))
            <a href="{{ route('homepage') }}" class="btn btn-outline-primary" aria-label="Reset filter"><i class="fas fa-undo" aria-hidden="true"></i></a>
          @endif
        </div>
      </form>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end mt-5 mb-4 gap-2">
      <div>
        <h2 class="mb-1">Daftar Mobil</h2>
        <p class="text-muted mb-0">Menampilkan {{ $cars->count() }} mobil. Harga per hari, belum termasuk deposit.</p>
      </div>
    </div>

    @if($cars->isEmpty())
      <div class="rm-empty">
        <div class="rm-empty-icon" aria-hidden="true">🚗</div>
        <h3 class="h5">Tidak ada mobil yang cocok</h3>
        <p class="mb-3">Coba longgarkan filter status, transmisi, atau jumlah kursi.</p>
        <a href="{{ route('homepage') }}" class="btn btn-primary">Lihat Semua Mobil</a>
      </div>
    @else
      <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4">
        @foreach($cars as $car)
          <div class="col">
            <article class="card rm-car-card">
              <div class="rm-car-photo">
                <img src="{{ Storage::url($car->gambar) }}" onerror="this.onerror=null;this.src='{{ asset('img/s-1.png') }}'" alt="Foto {{ $car->nama_mobil }}" loading="lazy">
                <span class="badge badge-status {{ $car->status === 'tersedia' ? 'badge-tersedia' : 'badge-tidak-tersedia' }}">{{ ucfirst($car->status) }}</span>
              </div>
              <div class="card-body d-flex flex-column">
                <h3 class="rm-car-name">{{ $car->nama_mobil }}</h3>
                <div class="rm-price">Rp{{ number_format($car->harga_sewa, 0, ',', '.') }}<small> / hari</small></div>
                <ul class="rm-spec">
                  <li><span>Bahan bakar</span> {{ $car->bahan_bakar }}</li>
                  <li><span>Kursi</span> {{ $car->jumlah_kursi }}</li>
                  <li><span>Transmisi</span> {{ ucfirst($car->transmisi) }}</li>
                  @if($car->ac)<li>AC</li>@endif
                </ul>
                <div class="d-flex gap-2 mt-4 mt-auto pt-2">
                  <a class="btn btn-primary flex-fill {{ $car->status !== 'tersedia' ? 'disabled' : '' }}"
                     @if($car->status !== 'tersedia') aria-disabled="true" tabindex="-1" @endif
                     href="{{ route('orders.create', $car->slug) }}">Sewa</a>
                  <a class="btn btn-outline-primary flex-fill" href="{{ route('detail', $car->slug) }}">Detail</a>
                </div>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

@if(!empty($rentalSettings['rental_terms']))
<section class="py-5" style="background:#eaf1fa">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body p-4 p-md-5">
            <h2 class="h4 mb-3"><i class="fas fa-file-contract me-2" aria-hidden="true"></i>Syarat Sewa</h2>
            <ul class="mb-3">
              @foreach(preg_split('/\r\n|\r|\n/', $rentalSettings['rental_terms']) as $syarat)
                @if(trim($syarat) !== '')<li>{{ trim($syarat) }}</li>@endif
              @endforeach
            </ul>
            <p class="text-muted mb-0">
              Deposit Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }},
              denda keterlambatan Rp{{ number_format((int) $rentalSettings['late_fee_per_day'], 0, ',', '.') }}/hari.
              @if(!empty($rentalSettings['whatsapp']))Hubungi kami via WhatsApp {{ $rentalSettings['whatsapp'] }}.@endif
              @if(!empty($rentalSettings['operating_hours']))Jam operasional: {{ $rentalSettings['operating_hours'] }}.@endif
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif
@endsection
