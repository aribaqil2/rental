@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Ringkasan armada dan aktivitas rental hari ini.</p>
    </div>
    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary mt-2 mt-md-0">
        <i class="fas fa-plus mr-1" aria-hidden="true"></i> Tambah Mobil
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card rm-stat">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="rm-stat-label">Total Mobil</div>
                    <div class="rm-stat-value">{{ $totalMobil }}</div>
                    <a href="{{ route('admin.cars.index') }}" class="small font-weight-bold">Kelola armada &rarr;</a>
                </div>
                <span class="rm-stat-icon blue"><i class="fas fa-car" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card rm-stat">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="rm-stat-label">Mobil Tersedia</div>
                    <div class="rm-stat-value">{{ $mobilTersedia }}</div>
                    <span class="small text-muted">dari {{ $totalMobil }} unit</span>
                </div>
                <span class="rm-stat-icon green"><i class="fas fa-check-circle" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card rm-stat">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="rm-stat-label">Sedang Disewa</div>
                    <div class="rm-stat-value">{{ max(0, $totalMobil - $mobilTersedia) }}</div>
                    <a href="{{ route('admin.tracking.index') }}" class="small font-weight-bold">Pantau GPS &rarr;</a>
                </div>
                <span class="rm-stat-icon amber"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card rm-stat">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="rm-stat-label">Pesan Masuk</div>
                    <div class="rm-stat-value">{{ $totalPesan }}</div>
                    <a href="{{ route('admin.messages.index') }}" class="small font-weight-bold">Baca pesan &rarr;</a>
                </div>
                <span class="rm-stat-icon violet"><i class="fas fa-envelope" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header">Ketersediaan Armada</div>
            <div class="card-body">
                @php $persen = $totalMobil > 0 ? round($mobilTersedia / $totalMobil * 100) : 0; @endphp
                <div class="d-flex justify-content-between mb-2">
                    <span class="font-weight-bold">{{ $mobilTersedia }} dari {{ $totalMobil }} mobil tersedia</span>
                    <span class="font-weight-bold text-primary">{{ $persen }}%</span>
                </div>
                <div class="progress" style="height:14px" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase mobil tersedia">
                    <div class="progress-bar bg-success" style="width: {{ $persen }}%"></div>
                </div>
                <p class="text-muted small mt-3 mb-0">Status berubah otomatis mengikuti booking yang sedang berjalan dan dapat diatur manual di menu Daftar Mobil.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header">Akses Cepat</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3"><a class="btn btn-outline-primary btn-block" href="{{ route('admin.orders.index') }}"><i class="fas fa-calendar-check mr-1" aria-hidden="true"></i> Booking</a></div>
                    <div class="col-6 mb-3"><a class="btn btn-outline-primary btn-block" href="{{ route('admin.tracking.index') }}"><i class="fas fa-map-marker-alt mr-1" aria-hidden="true"></i> Tracking GPS</a></div>
                    <div class="col-6 mb-3"><a class="btn btn-outline-primary btn-block" href="{{ route('admin.reports.index') }}"><i class="fas fa-chart-bar mr-1" aria-hidden="true"></i> Laporan</a></div>
                    <div class="col-6 mb-3"><a class="btn btn-outline-primary btn-block" href="{{ route('admin.settings.index') }}"><i class="fas fa-cog mr-1" aria-hidden="true"></i> Pengaturan</a></div>
                </div>
                <p class="text-muted small mb-0">Kelola booking, pantau posisi unit, lihat pendapatan, dan atur profil rental dari satu panel.</p>
            </div>
        </div>
    </div>
</div>
@endsection
