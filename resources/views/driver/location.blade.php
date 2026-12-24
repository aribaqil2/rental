@extends('layouts.frontend')
@section('content')
<section class="py-5"><div class="container" style="max-width:720px">
<h2>Berbagi Lokasi Driver</h2>
<p>Halaman ini mengirim posisi HP Anda ke aplikasi rental untuk mobil yang token GPS-nya dimasukkan di bawah. Minta token kepada admin (menu Tracking GPS). Di produksi halaman ini <strong>wajib HTTPS</strong>, karena browser hanya mengizinkan geolocation pada koneksi aman.</p>
<div class="card mb-4"><div class="card-body">
<label class="form-label">Token GPS mobil</label>
<input id="token" class="form-control mb-3" placeholder="Tempel token dari admin" autocomplete="off">
<button id="mulai" class="btn btn-primary">Mulai Berbagi Lokasi</button>
<button id="berhenti" class="btn btn-outline-danger" disabled>Berhenti</button>
<p id="status" class="mt-3 mb-0 text-muted">Belum berjalan.</p>
</div></div>
<div class="card"><div class="card-body">
<h5>Kirim Posisi Manual (uji coba)</h5>
<div class="row g-3">
<div class="col-md-5"><label class="form-label">Latitude</label><input id="lat" class="form-control" value="-7.718000"></div>
<div class="col-md-5"><label class="form-label">Longitude</label><input id="lng" class="form-control" value="109.015000"></div>
<div class="col-md-2 d-flex align-items-end"><button id="manual" class="btn btn-secondary w-100">Kirim</button></div>
</div>
</div></div>
</div></section>
<script>
let watchId = null;
const statusEl = document.getElementById('status');
async function kirim(latitude, longitude, speed, heading, accuracy) {
    const token = document.getElementById('token').value.trim();
    if (!token) { statusEl.textContent = 'Isi token GPS dulu.'; return; }
    try {
        const respon = await fetch('/api/gps/locations', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-GPS-Token': token},
            body: JSON.stringify({latitude, longitude, speed, heading, accuracy, source: 'driver_phone'})
        });
        const data = await respon.json();
        statusEl.textContent = respon.ok
            ? 'Posisi terkirim ' + new Date().toLocaleTimeString() + ' (' + latitude.toFixed(6) + ', ' + longitude.toFixed(6) + ')'
            : 'Gagal: ' + (data.message || respon.status);
    } catch (e) { statusEl.textContent = 'Gagal mengirim: ' + e.message; }
}
document.getElementById('mulai').onclick = () => {
    if (!navigator.geolocation) { statusEl.textContent = 'Browser tidak mendukung geolocation.'; return; }
    watchId = navigator.geolocation.watchPosition(
        pos => kirim(pos.coords.latitude, pos.coords.longitude,
            pos.coords.speed === null ? null : pos.coords.speed * 3.6,
            pos.coords.heading, pos.coords.accuracy),
        err => statusEl.textContent = 'Geolocation gagal: ' + err.message + ' (pastikan izin lokasi dan HTTPS)',
        {enableHighAccuracy: true, maximumAge: 5000}
    );
    document.getElementById('mulai').disabled = true;
    document.getElementById('berhenti').disabled = false;
    statusEl.textContent = 'Menunggu posisi GPS...';
};
document.getElementById('berhenti').onclick = () => {
    if (watchId !== null) navigator.geolocation.clearWatch(watchId);
    watchId = null;
    document.getElementById('mulai').disabled = false;
    document.getElementById('berhenti').disabled = true;
    statusEl.textContent = 'Berhenti berbagi lokasi.';
};
document.getElementById('manual').onclick = () => kirim(
    parseFloat(document.getElementById('lat').value),
    parseFloat(document.getElementById('lng').value), 0, null, null);
</script>
@endsection
