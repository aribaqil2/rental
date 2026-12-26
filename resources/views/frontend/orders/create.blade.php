@extends('layouts.frontend')
@section('title', 'Booking ' . $car->nama_mobil)
@section('content')
<header class="rm-page-head">
  <div class="container">
    <h1 class="h2">Booking {{ $car->nama_mobil }}</h1>
    <p>Isi data penyewa dan jadwal sewa. Admin akan mengonfirmasi booking Anda.</p>
  </div>
</header>

<section class="py-5">
  <div class="container">
    <div class="rm-steps" aria-label="Langkah booking">
      <div class="rm-step active"><strong>1. Isi Booking</strong>Data &amp; jadwal sewa</div>
      <div class="rm-step"><strong>2. Konfirmasi Admin</strong>Booking diperiksa</div>
      <div class="rm-step"><strong>3. Pembayaran</strong>Transfer / QRIS</div>
      <div class="rm-step"><strong>4. Ambil Mobil</strong>Unit siap digunakan</div>
    </div>

    @if($errors->any())
      <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif
    @if($car->status !== 'tersedia')
      <div class="alert alert-warning" role="alert">Mobil ini sedang tidak tersedia, booking belum bisa dibuat.</div>
    @endif

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body p-4">
            <form method="POST" action="{{ route('orders.store', $car) }}" enctype="multipart/form-data" class="row g-3">
              @csrf
              <div class="col-md-6">
                <label class="form-label" for="customer_name">Nama penyewa</label>
                <input id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name) }}" required autocomplete="name">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="customer_phone">Telepon / WhatsApp</label>
                <input id="customer_phone" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx">
                <div class="form-text">Dipakai untuk konfirmasi dan notifikasi booking.</div>
              </div>
              <div class="col-12">
                <label class="form-label" for="customer_address">Alamat</label>
                <textarea id="customer_address" name="customer_address" class="form-control" rows="2" autocomplete="street-address">{{ old('customer_address') }}</textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="pickup_at">Tanggal &amp; waktu ambil</label>
                <input id="pickup_at" type="datetime-local" name="pickup_at" class="form-control" value="{{ old('pickup_at') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="return_at">Tanggal &amp; waktu kembali</label>
                <input id="return_at" type="datetime-local" name="return_at" class="form-control" value="{{ old('return_at') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="ktp">Foto KTP <span class="text-muted fw-normal">(opsional, privat)</span></label>
                <input id="ktp" type="file" name="ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="sim">Foto SIM <span class="text-muted fw-normal">(opsional, privat)</span></label>
                <input id="sim" type="file" name="sim" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
              </div>
              <div class="col-12">
                <label class="form-label" for="notes">Catatan</label>
                <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="Mis. antar ke alamat, tambah sopir, dan sebagainya">{{ old('notes') }}</textarea>
              </div>
              <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary btn-lg" @disabled($car->status !== 'tersedia')>
                  <i class="fas fa-calendar-check me-2" aria-hidden="true"></i>Buat Booking
                </button>
                <a href="{{ route('detail', $car->slug) }}" class="btn btn-outline-primary btn-lg">Kembali ke Detail</a>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card rm-booking-panel">
          <div class="rm-car-photo">
            <img src="{{ Storage::url($car->gambar) }}" onerror="this.onerror=null;this.src='{{ asset('img/s-1.png') }}'" alt="Foto {{ $car->nama_mobil }}">
            <span class="badge badge-status {{ $car->status === 'tersedia' ? 'badge-tersedia' : 'badge-tidak-tersedia' }}">{{ ucfirst($car->status) }}</span>
          </div>
          <div class="card-body p-4">
            <h2 class="h5 mb-3">Ringkasan Harga</h2>
            <div class="rm-summary-row"><span class="text-muted">Mobil</span><strong>{{ $car->nama_mobil }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Harga per hari</span><strong>Rp{{ number_format($car->harga_sewa, 0, ',', '.') }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Durasi</span><strong id="rm-duration">— hari</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Subtotal sewa</span><strong id="rm-subtotal">Rp0</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Deposit</span><strong>Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }}</strong></div>
            <div class="rm-summary-row rm-summary-total"><span>Perkiraan total</span><span id="rm-total">Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }}</span></div>
            <p class="text-muted small mt-3 mb-0">Durasi dihitung per 24 jam dan dibulatkan ke atas. Total final mengikuti perhitungan sistem saat booking dibuat.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@push('scripts')
<script>
(function () {
  var price = {{ (int) $car->harga_sewa }};
  var deposit = {{ (int) $rentalSettings['deposit'] }};
  var pickup = document.getElementById('pickup_at');
  var ret = document.getElementById('return_at');
  var fmt = function (n) { return 'Rp' + n.toLocaleString('id-ID'); };
  function update() {
    var days = 0;
    if (pickup.value && ret.value) {
      var diff = new Date(ret.value) - new Date(pickup.value);
      if (diff > 0) days = Math.ceil(diff / 86400000);
    }
    document.getElementById('rm-duration').textContent = days ? days + ' hari' : '— hari';
    document.getElementById('rm-subtotal').textContent = fmt(days * price);
    document.getElementById('rm-total').textContent = fmt(days * price + deposit);
  }
  pickup.addEventListener('change', update);
  ret.addEventListener('change', update);
  update();
})();
</script>
@endpush
@endsection
