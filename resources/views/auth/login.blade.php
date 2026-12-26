@extends('layouts.app')

@section('content')
<div class="rm-auth-wrap">
  <div class="container">
    <div class="card rm-auth-card">
      <div class="rm-auth-head">
        <span class="rm-brand-mark" style="width:52px;height:52px;font-size:1.4rem"><i class="fas fa-car-side" aria-hidden="true"></i></span>
        <h1>Selamat Datang</h1>
        <p>Masuk untuk booking dan memantau sewa Anda.</p>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
            @error('email')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
          </div>
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="small fw-bold">Lupa kata sandi?</a>
            @endif
          </div>
          <button type="submit" class="btn btn-primary w-100 btn-lg">Login</button>
          <p class="text-center text-muted mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold">Daftar sekarang</a></p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
