@extends('layouts.frontend')
@section('title', 'Booking ' . $order->booking_code)
@section('content')
<header class="rm-page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h2">Booking {{ $order->booking_code }}</h1>
      <p>{{ $order->car?->nama_mobil }} &middot; {{ $order->duration_days }} hari</p>
    </div>
    <span class="badge badge-status badge-{{ $order->status }}" style="font-size:.95rem;padding:.6em 1.1em">{{ $order->statusLabel() }}</span>
  </div>
</header>

<section class="py-5">
  <div class="container">
    @if($errors->any())
      <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card mb-4">
          <div class="card-header"><i class="fas fa-receipt me-2" aria-hidden="true"></i>Ringkasan Booking</div>
          <div class="card-body p-4">
            <div class="rm-summary-row"><span class="text-muted">Mobil</span><strong>{{ $order->car?->nama_mobil }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Ambil</span><strong>{{ $order->pickup_at?->format('d-m-Y H:i') }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Kembali</span><strong>{{ $order->return_at?->format('d-m-Y H:i') }} ({{ $order->duration_days }} hari)</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Subtotal sewa</span><strong>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Deposit</span><strong>Rp{{ number_format($order->deposit, 0, ',', '.') }}</strong></div>
            @if($order->late_fee > 0)
              <div class="rm-summary-row"><span class="text-muted">Denda keterlambatan</span><strong class="text-danger">Rp{{ number_format($order->late_fee, 0, ',', '.') }}</strong></div>
            @endif
            <div class="rm-summary-row rm-summary-total"><span>Total</span><span>Rp{{ number_format($order->grandTotal(), 0, ',', '.') }}</span></div>
            <div class="rm-summary-row"><span class="text-muted">Sudah dibayar</span><strong class="text-success">Rp{{ number_format($order->paidAmount(), 0, ',', '.') }}</strong></div>
            <div class="rm-summary-row"><span class="text-muted">Sisa pembayaran</span><strong>Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}</strong></div>

            <div class="d-flex flex-wrap gap-2 mt-4">
              <a class="btn btn-outline-primary" href="{{ route('orders.invoice', $order) }}" target="_blank" rel="noopener">
                <i class="fas fa-print me-2" aria-hidden="true"></i>Cetak Invoice
              </a>
              @if($order->status === 'pending')
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan booking ini?')">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger">Batalkan Booking</button>
                </form>
              @endif
            </div>
          </div>
        </div>

        @if($order->status === 'ongoing')
          <div class="card mb-4">
            <div class="card-header"><i class="fas fa-map-marker-alt me-2" aria-hidden="true"></i>Posisi Mobil Anda</div>
            <div class="card-body p-4">
              @if($lokasiMobil)
                <p class="mb-3">
                  <span class="badge badge-status {{ $lokasiMobil->isOnline() ? 'badge-tersedia' : 'badge-tidak-tersedia' }}">{{ $lokasiMobil->isOnline() ? 'Online' : 'Offline' }}</span>
                  <span class="text-muted ms-2">{{ $lokasiMobil->speed ?? 0 }} km/jam &middot; terakhir {{ $lokasiMobil->recorded_at->diffForHumans() }}</span>
                </p>
                <div id="peta-mobil" style="height:320px"></div>
                <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
                <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
                <script>
                  const petaMobil = L.map('peta-mobil').setView([{{ $lokasiMobil->latitude }}, {{ $lokasiMobil->longitude }}], 15);
                  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'}).addTo(petaMobil);
                  L.marker([{{ $lokasiMobil->latitude }}, {{ $lokasiMobil->longitude }}], {icon: L.divIcon({className:'',html:'<div class="rm-map-pin"></div>',iconSize:[30,30],iconAnchor:[15,28],popupAnchor:[0,-26]})}).addTo(petaMobil)
                    .bindPopup(@json($order->car?->nama_mobil)).openPopup();
                </script>
              @else
                <p class="text-muted mb-0">Posisi mobil belum tersedia. GPS tracker/HP driver belum mengirim data.</p>
              @endif
            </div>
          </div>
        @endif

        <div class="card">
          <div class="card-header"><i class="fas fa-history me-2" aria-hidden="true"></i>Riwayat Pembayaran</div>
          @if($order->payments->isEmpty())
            <div class="card-body"><p class="text-muted mb-0">Belum ada pembayaran tercatat.</p></div>
          @else
            <div class="table-responsive">
              <table class="table align-middle">
                <thead><tr><th>Metode</th><th class="text-end">Jumlah</th><th>Status</th><th>Waktu</th></tr></thead>
                <tbody>
                  @foreach($order->payments as $payment)
                    <tr>
                      <td class="fw-bold">{{ strtoupper($payment->method) }}</td>
                      <td class="text-end">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                      <td>
                        <span class="badge badge-status {{ $payment->status === 'paid' ? 'badge-completed' : ($payment->status === 'pending' ? 'badge-pending' : 'badge-rejected') }}">
                          {{ ['paid' => 'Lunas', 'pending' => 'Menunggu verifikasi', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'][$payment->status] ?? $payment->status }}
                        </span>
                      </td>
                      <td>{{ $payment->paid_at?->format('d-m-Y H:i') ?? $payment->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card rm-booking-panel">
          <div class="card-header"><i class="fas fa-wallet me-2" aria-hidden="true"></i>Instruksi Pembayaran</div>
          <div class="card-body p-4">
            @if($order->remainingAmount() <= 0)
              <div class="alert alert-success mb-0">Pembayaran sudah lunas. Terima kasih.</div>
            @else
              <p>Transfer ke <strong>{{ $rentalSettings['bank_name'] ?: 'bank' }} {{ $rentalSettings['bank_account'] ?: '(nomor rekening belum diatur admin)' }}</strong>
                a.n. <strong>{{ $rentalSettings['bank_holder'] ?: $rentalSettings['name'] }}</strong>, lalu unggah bukti di bawah. Atau bayar QRIS/Midtrans.</p>
              <form method="POST" action="{{ route('orders.paymentProof', $order) }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-6">
                  <label class="form-label" for="method">Metode</label>
                  <select id="method" name="method" class="form-select">
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                    <option value="tunai">Tunai</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="amount">Jumlah (Rp)</label>
                  <input id="amount" type="number" name="amount" class="form-control" value="{{ $order->remainingAmount() }}" min="1" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="proof">Bukti pembayaran</label>
                  <input id="proof" type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                  <div class="form-text">JPG, PNG, atau PDF. Admin memverifikasi sebelum status lunas.</div>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary w-100"><i class="fas fa-upload me-2" aria-hidden="true"></i>Unggah Bukti</button>
                </div>
              </form>
              <div class="text-center text-muted my-3">— atau —</div>
              <form method="POST" action="{{ route('orders.payMidtrans', $order) }}">
                @csrf
                <button type="submit" class="btn btn-success w-100">Bayar QRIS / Midtrans{{ config('rental.midtrans.server_key') ? '' : ' (simulasi)' }}</button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
