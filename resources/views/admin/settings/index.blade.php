@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header"><h3 class="mb-0">Pengaturan Rental</h3></div><div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<h5 class="mt-2 mb-3"><i class="fas fa-building mr-2 text-primary" aria-hidden="true"></i>Profil Rental</h5>
<div class="row">
<div class="col-md-6 form-group"><label for="set-name">Nama rental</label><input id="set-name" name="name" class="form-control" value="{{ old('name', $settings['name']) }}" required></div>
<div class="col-md-6 form-group"><label>Jam operasional</label><input name="operating_hours" class="form-control" value="{{ old('operating_hours', $settings['operating_hours']) }}" placeholder="mis. Setiap hari 07.00-21.00"></div>
<div class="col-md-12 form-group"><label>Alamat</label><textarea name="address" class="form-control" rows="2">{{ old('address', $settings['address']) }}</textarea></div>
</div>
<h5 class="mt-4 mb-3"><i class="fas fa-address-book mr-2 text-primary" aria-hidden="true"></i>Kontak</h5>
<div class="row">
<div class="col-md-4 form-group"><label>Telepon</label><input name="phone" class="form-control" value="{{ old('phone', $settings['phone']) }}"></div>
<div class="col-md-4 form-group"><label>WhatsApp publik</label><input name="whatsapp" class="form-control" value="{{ old('whatsapp', $settings['whatsapp']) }}" placeholder="08xxxxxxxxxx"></div>
<div class="col-md-4 form-group"><label>WhatsApp admin (notifikasi booking)</label><input name="admin_whatsapp" class="form-control" value="{{ old('admin_whatsapp', $settings['admin_whatsapp']) }}" placeholder="08xxxxxxxxxx"></div>
<div class="col-md-6 form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $settings['email']) }}"></div>
</div>
<h5 class="mt-4 mb-3"><i class="fas fa-wallet mr-2 text-primary" aria-hidden="true"></i>Keuangan &amp; Rekening</h5>
<div class="row">
<div class="col-md-3 form-group"><label>Deposit (Rp)</label><input type="number" min="0" name="deposit" class="form-control" value="{{ old('deposit', $settings['deposit']) }}" required></div>
<div class="col-md-3 form-group"><label>Denda per hari (Rp)</label><input type="number" min="0" name="late_fee_per_day" class="form-control" value="{{ old('late_fee_per_day', $settings['late_fee_per_day']) }}" required></div>
<div class="col-md-4 form-group"><label>Nama bank</label><input name="bank_name" class="form-control" value="{{ old('bank_name', $settings['bank_name']) }}"></div>
<div class="col-md-4 form-group"><label>Nomor rekening</label><input name="bank_account" class="form-control" value="{{ old('bank_account', $settings['bank_account']) }}"></div>
<div class="col-md-4 form-group"><label>Atas nama rekening</label><input name="bank_holder" class="form-control" value="{{ old('bank_holder', $settings['bank_holder']) }}"></div>
</div>
<h5 class="mt-4 mb-3"><i class="fas fa-file-contract mr-2 text-primary" aria-hidden="true"></i>Syarat Sewa</h5>
<div class="row">
<div class="col-md-12 form-group"><label for="set-terms">Syarat sewa</label><textarea id="set-terms" name="rental_terms" class="form-control" rows="6" placeholder="Satu syarat per baris">{{ old('rental_terms', $settings['rental_terms']) }}</textarea></div>
</div>
<button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save mr-1" aria-hidden="true"></i>Simpan Pengaturan</button>
</form>
</div></div>
@endsection
