@extends('layouts.frontend')

@section('content')
<div class="" id="beranda">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="img/s-1.png" class="d-block w-100" alt="..." />
          
        </div>
        <div class="carousel-item">
          <img src="img/s-2.png" class="d-block w-100" alt="..." />
          
        </div>
        <div class="carousel-item">
          <img src="img/s-3.png" class="d-block w-100" alt="..." />
        </div>
        <div class="carousel-item">
          <img src="img/s-4.png" class="d-block w-100" alt="..." />
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
</div>


<!-- section -->
<section class="py-5">
  <div class="container px-4 px-lg-5 mt-5">
    <h3 class="text-center mb-4">Daftar Mobil</h3>
    <form method="GET" class="row g-2 justify-content-center mb-5">
      <div class="col-md-2"><select name="status" class="form-select">
        <option value="">Semua status</option>
        <option value="tersedia" @selected(($filters['status'] ?? null) === 'tersedia')>Tersedia</option>
        <option value="tidak tersedia" @selected(($filters['status'] ?? null) === 'tidak tersedia')>Tidak tersedia</option>
      </select></div>
      <div class="col-md-2"><select name="transmisi" class="form-select">
        <option value="">Semua transmisi</option>
        <option value="manual" @selected(($filters['transmisi'] ?? null) === 'manual')>Manual</option>
        <option value="otomatis" @selected(($filters['transmisi'] ?? null) === 'otomatis')>Otomatis</option>
      </select></div>
      <div class="col-md-2"><input type="number" min="1" max="60" name="kursi" class="form-control" placeholder="Min. kursi" value="{{ $filters['kursi'] ?? '' }}"></div>
      <div class="col-md-2"><select name="urut" class="form-select">
        <option value="">Terbaru</option>
        <option value="termurah" @selected(($filters['urut'] ?? null) === 'termurah')>Harga termurah</option>
        <option value="termahal" @selected(($filters['urut'] ?? null) === 'termahal')>Harga termahal</option>
      </select></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>
    <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
      
      @foreach($cars as $car)    
      <div class="col mb-5">
        <div class="card h-100">
          <!-- Sale badge-->
          <div
            class="badge badge-custom {{ $car->status == 'tersedia' ? 'bg-success' : 'bg-warning' }} text-white position-absolute"
            style="top: 0; right: 0"
          >
          {{ $car->status }}
          </div>
          <!-- Product image-->
          <img
            class="card-img-top"
            src="{{ Storage::url($car->gambar) }}"
            alt="{{ $car->nama_mobil }}"
          />
          <!-- Product details-->
          <div class="card-body card-body-custom pt-4">
            <div class="text-center">
              <!-- Product name-->
              <h5 class="fw-bolder">{{ $car->nama_mobil }}</h5>
              <!-- Product price-->
              <div class="rent-price mb-3">
                <span class="text-primary">Rp.{{ number_format($car->harga_sewa) }}/</span>day
              </div>
              <ul class="list-unstyled list-style-group">
                <li
                  class="border-bottom p-2 d-flex justify-content-between"
                >
                  <span>Bahan bakar</span>
                  <span style="font-weight: 600">{{ $car->bahan_bakar }}</span>
                </li>
                <li
                  class="border-bottom p-2 d-flex justify-content-between"
                >
                  <span>Jumlah Kursi</span>
                  <span style="font-weight: 600">{{ $car->jumlah_kursi }}</span>
                </li>
                <li
                  class="border-bottom p-2 d-flex justify-content-between"
                >
                  <span>Transmisi</span>
                  <span style="font-weight: 600">{{ $car->transmisi }}</span>
                </li>
              </ul>
            </div>
          </div>
          <!-- Product actions-->
          <div class="card-footer border-top-0 bg-transparent">
            <div class="text-center">
              <a class="btn btn-primary mt-auto" href="{{ route('orders.create', $car->slug) }}">Sewa</a>
              <a
                class="btn btn-info mt-auto text-white"
                href="{{ route('detail', $car->slug) }}"
                >Detail</a
              >
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@if(!empty($rentalSettings['rental_terms']))
<section class="py-5 bg-light"><div class="container px-4 px-lg-5">
  <h3 class="text-center mb-4">Syarat Sewa</h3>
  <div class="row justify-content-center"><div class="col-lg-8">
    <ul>
      @foreach(preg_split('/\r\n|\r|\n/', $rentalSettings['rental_terms']) as $syarat)
        @if(trim($syarat) !== '')<li>{{ trim($syarat) }}</li>@endif
      @endforeach
    </ul>
    <p class="text-muted">Deposit Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }},
    denda keterlambatan Rp{{ number_format((int) $rentalSettings['late_fee_per_day'], 0, ',', '.') }}/hari.
    @if($rentalSettings['whatsapp'])Hubungi kami via WhatsApp {{ $rentalSettings['whatsapp'] }}.@endif
    @if($rentalSettings['operating_hours'])Jam operasional: {{ $rentalSettings['operating_hours'] }}.@endif</p>
  </div></div>
</div></section>
@endif
@endsection



