@extends('layouts.frontend')
@section('content')
<section class="py-5"><div class="container">
<h2>Booking {{ $car->nama_mobil }}</h2>
<p>Harga Rp{{ number_format($car->harga_sewa, 0, ',', '.') }}/hari, deposit Rp{{ number_format((int) $rentalSettings['deposit'], 0, ',', '.') }}. Status: {{ $car->status }}</p>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('orders.store', $car) }}" enctype="multipart/form-data" class="row g-3">
@csrf
<div class="col-md-6"><label class="form-label">Nama penyewa</label><input name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Telepon/WhatsApp</label><input name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea name="customer_address" class="form-control">{{ old('customer_address') }}</textarea></div>
<div class="col-md-6"><label class="form-label">Tanggal/waktu ambil</label><input type="datetime-local" name="pickup_at" class="form-control" value="{{ old('pickup_at') }}" required></div>
<div class="col-md-6"><label class="form-label">Tanggal/waktu kembali</label><input type="datetime-local" name="return_at" class="form-control" value="{{ old('return_at') }}" required></div>
<div class="col-md-6"><label class="form-label">Foto KTP (opsional, privat)</label><input type="file" name="ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf"></div>
<div class="col-md-6"><label class="form-label">Foto SIM (opsional, privat)</label><input type="file" name="sim" class="form-control" accept=".jpg,.jpeg,.png,.pdf"></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control">{{ old('notes') }}</textarea></div>
<div class="col-12"><button class="btn btn-primary" @disabled($car->status !== 'tersedia')>Buat Booking</button></div>
</form></div></section>
@endsection
