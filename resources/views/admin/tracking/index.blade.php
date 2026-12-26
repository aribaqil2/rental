@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-1">Tracking GPS</h1>
    <p class="text-muted mb-4">Posisi terakhir seluruh armada, diperbarui otomatis.</p>
    @if(session('message'))<div class="alert alert-success">{{ session('message') }}</div>@endif
    @if(session('gps_token'))
        <div class="alert alert-warning">
            Token GPS <strong>{{ session('gps_token_car') }}</strong> (tampil sekali, salin sekarang):
            <code class="d-block mt-2" style="word-break:break-all">{{ session('gps_token') }}</code>
        </div>
    @endif
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-body p-0">
                    <div id="peta" style="height:560px"></div>
                </div>
            </div>
            <p class="text-muted small mt-2">Peta diperbarui otomatis tiap 10 detik. Klik nama mobil untuk melihat riwayat perjalanan hari ini. Online bila data terakhir &le; {{ config('rental.gps.online_minutes') }} menit.</p>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Mobil</h6></div>
                <div class="list-group list-group-flush rm-tracking-list" id="daftar-mobil">
                    @foreach($cars as $car)
                        <div class="list-group-item rm-tracking-item" data-car="{{ $car->id }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <button type="button" class="btn btn-link p-0 text-left font-weight-bold" onclick="fokusMobil({{ $car->id }})">{{ $car->nama_mobil }}</button>
                                <span class="badge badge-status badge-tidak-tersedia" data-role="status">Memuat</span>
                            </div>
                            <div class="small text-muted" data-role="detail">Memuat posisi...</div>
                            <form method="POST" action="{{ route('admin.tracking.token', $car) }}" class="mt-2"
                                  onsubmit="return confirm('Buat token GPS baru? Token lama langsung tidak berlaku.')">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary">{{ $car->gps_token_hash ? 'Ganti Token GPS' : 'Buat Token GPS' }}</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
const peta = L.map('peta').setView([{{ $centerLatitude }}, {{ $centerLongitude }}], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(peta);

const marker = {};
const jalur = {};
let dataTerakhir = null;

function fokusMobil(id) {
    if (!dataTerakhir) return;
    const posisi = dataTerakhir.positions.find(p => p.car_id === id);
    if (posisi && posisi.latitude !== null) {
        peta.setView([posisi.latitude, posisi.longitude], 15);
        if (marker[id]) marker[id].openPopup();
    }
    Object.values(jalur).forEach(j => peta.removeLayer(j));
    const riwayat = (dataTerakhir.history[id] || []).map(t => [t.latitude, t.longitude]);
    if (riwayat.length > 1) {
        jalur[id] = L.polyline(riwayat, {color: '#4e73df', weight: 4}).addTo(peta);
        peta.fitBounds(jalur[id].getBounds(), {padding: [30, 30]});
    }
}

async function muatData() {
    try {
        const respon = await fetch('{{ route('admin.tracking.data') }}', {headers: {'Accept': 'application/json'}});
        if (!respon.ok) return;
        dataTerakhir = await respon.json();
        dataTerakhir.positions.forEach(p => {
            const item = document.querySelector(`[data-car="${p.car_id}"]`);
            if (item) {
                const badge = item.querySelector('[data-role="status"]');
                badge.textContent = p.latitude === null ? 'Belum ada data' : (p.online ? 'Online' : 'Offline');
                badge.className = 'badge badge-status ' + (p.online ? 'badge-tersedia' : 'badge-tidak-tersedia');
                item.querySelector('[data-role="detail"]').textContent = p.latitude === null
                    ? 'Belum pernah mengirim posisi.'
                    : `${p.speed ?? 0} km/jam · ${p.recorded_label} · sumber: ${p.source}`;
            }
            if (p.latitude === null) return;
            const isi = `<strong>${p.nama_mobil}</strong><br>${p.online ? 'Online' : 'Offline'} · ${p.speed ?? 0} km/jam<br>${p.recorded_label} (${p.source})`;
            if (marker[p.car_id]) {
                marker[p.car_id].setLatLng([p.latitude, p.longitude]).setPopupContent(isi);
            } else {
                marker[p.car_id] = L.marker([p.latitude, p.longitude], {icon: L.divIcon({className:'',html:'<div class="rm-map-pin"></div>',iconSize:[30,30],iconAnchor:[15,28],popupAnchor:[0,-26]})}).addTo(peta).bindPopup(isi);
            }
        });
    } catch (e) { /* polling berikutnya mencoba lagi */ }
}
muatData();
setInterval(muatData, 10000);
</script>
@endsection
