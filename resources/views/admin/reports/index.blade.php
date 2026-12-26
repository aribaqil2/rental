@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header"><h3 class="mb-0">Laporan Rental</h3></div><div class="card-body">
<form method="GET" class="form-inline mb-3">
<label class="mr-2">Dari</label><input type="date" name="from" value="{{ $from }}" class="form-control mr-2">
<label class="mr-2">Sampai</label><input type="date" name="to" value="{{ $to }}" class="form-control mr-2">
<button class="btn btn-primary mr-2">Tampilkan</button>
<a class="btn btn-success" href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}">Ekspor CSV</a>
</form>
<div class="row mb-3">
<div class="col-md-3"><div class="card rm-stat"><div class="card-body"><div class="rm-stat-label">Pendapatan (lunas)</div><div class="rm-stat-value" style="font-size:1.35rem">Rp{{ number_format($summary['revenue'], 0, ',', '.') }}</div></div></div></div>
<div class="col-md-3"><div class="card rm-stat"><div class="card-body"><div class="rm-stat-label">Total booking</div><div class="rm-stat-value" style="font-size:1.35rem">{{ $summary['booking_total'] }}</div></div></div></div>
<div class="col-md-3"><div class="card rm-stat"><div class="card-body"><div class="rm-stat-label">Denda terkumpul</div><div class="rm-stat-value" style="font-size:1.35rem">Rp{{ number_format($summary['late_fee_total'], 0, ',', '.') }}</div></div></div></div>
<div class="col-md-3"><div class="card rm-stat"><div class="card-body"><div class="rm-stat-label">Pembayaran lunas</div><div class="rm-stat-value" style="font-size:1.35rem">{{ $summary['paid_payment_count'] }}</div></div></div></div>
</div>
<h5>Booking per status</h5>
<table class="table"><thead><tr><th>Status</th><th>Jumlah</th></tr></thead><tbody>
@foreach($summary['by_status'] as $status => $count)
<tr><td>{{ $status }}</td><td>{{ $count }}</td></tr>
@endforeach
</tbody></table>
<h5>Mobil terlaris</h5>
<ol>
@forelse($summary['top_cars'] as $row)
<li>{{ $row['car']->nama_mobil }} — {{ $row['booking_count'] }} booking</li>
@empty<li>Belum ada booking pada periode ini.</li>@endforelse
</ol>
<h5>Utilisasi mobil ({{ $summary['days_in_period'] }} hari periode)</h5>
<div class="table-responsive"><table class="table">
<thead><tr><th>Mobil</th><th>Booking</th><th>Hari tersewa</th><th>Utilisasi</th><th>Pendapatan</th></tr></thead><tbody>
@forelse($summary['cars'] as $row)
<tr><td>{{ $row['car']->nama_mobil }}</td><td>{{ $row['booking_count'] }}</td><td>{{ $row['rented_days'] }}</td>
<td>{{ $row['utilization_percent'] }}%</td><td>Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td></tr>
@empty<tr><td colspan="5" class="text-center">Belum ada mobil</td></tr>@endforelse
</tbody></table></div>
</div></div>
@endsection
