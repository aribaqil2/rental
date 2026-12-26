{{-- Banner pasang aplikasi: muncul hanya bila browser mendukung,
     dan pilihan tutup diingat di localStorage. --}}
<div id="pwa-install-banner" class="rm-pwa-banner" hidden role="region" aria-label="Pasang aplikasi">
  <span class="rm-pwa-banner-icon"><i class="fas fa-car-side" aria-hidden="true"></i></span>
  <div class="rm-pwa-banner-text">
    <strong>Pasang aplikasi {{ $rentalSettings['name'] ?? 'Rental Mobil' }}</strong>
    <span id="pwa-ios-hint" hidden>Ketuk tombol <strong>Bagikan</strong>, lalu <strong>Tambahkan ke Layar Utama</strong>.</span>
    <span id="pwa-install-hint">Akses katalog dan booking lebih cepat dari layar utama HP Anda.</span>
  </div>
  <button type="button" id="pwa-install-button" class="btn btn-primary btn-sm" hidden>Pasang Aplikasi</button>
  <button type="button" id="pwa-install-close" class="rm-pwa-banner-close" aria-label="Tutup tawaran pasang aplikasi">&times;</button>
</div>
<script src="{{ asset('js/pwa.js') }}" defer></script>
