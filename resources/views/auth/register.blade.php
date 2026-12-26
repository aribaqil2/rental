@extends('layouts.app')

@section('content')
<div class="rm-auth-wrap">
  <div class="container">
    <div class="card rm-auth-card">
      <div class="rm-auth-head">
        <span class="rm-brand-mark" style="width:52px;height:52px;font-size:1.4rem"><i class="fas fa-car-side" aria-hidden="true"></i></span>
        <h1>Buat Akun</h1>
        <p>Daftar untuk booking mobil secara online.</p>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama Anda">
            @error('name')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
            @error('email')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            @error('password')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
          </div>
          <div class="mb-4">
            <label for="password-confirm" class="form-label">Konfirmasi Kata Sandi</label>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
          </div>
          <button type="submit" class="btn btn-primary w-100 btn-lg">Daftar</button>
          <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Login</a></p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
