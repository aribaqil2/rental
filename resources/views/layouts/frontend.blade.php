<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  @include('partials.pwa-head')
  <meta name="description" content="{{ $rentalSettings['name'] ?? 'Rental Mobil' }} — sewa mobil mudah, booking online, dan tracking GPS." />
  <title>@yield('title', $rentalSettings['name'] ?? 'Rental Mobil')</title>
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('fontawesome-free/css/all.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/rental-ui.css') }}" />
  @stack('styles')
</head>
<body>
  <nav class="navbar navbar-expand-lg rm-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand rm-brand" href="{{ route('homepage') }}">
        <span class="rm-brand-mark"><i class="fas fa-car-side" aria-hidden="true"></i></span>
        {{ $rentalSettings['name'] ?? 'Rental Mobil' }}
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka menu navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}" href="{{ route('homepage') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a></li>
          @auth
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Booking Saya</a></li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                Notifikasi
                @if(auth()->user()->unreadNotifications->count())
                  <span class="rm-notif-count">{{ auth()->user()->unreadNotifications->count() }}</span>
                @endif
              </a>
            </li>
            @if(auth()->user()->is_admin)
              <li class="nav-item"><a class="btn btn-outline-primary btn-sm ms-lg-2" href="{{ route('admin.dashboard.index') }}">Panel Admin</a></li>
            @endif
            <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link nav-link">Logout</button>
              </form>
            </li>
          @else
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a></li>
            <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2" href="{{ route('register') }}">Daftar</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  @if(session('success') || session('message'))
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') ?? session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  @endif
  @if(session('error'))
    <div class="container mt-3">
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  @endif

  <main>
    @yield('content')
  </main>

  <footer class="rm-footer">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-md-4">
          <a class="rm-brand text-white" href="{{ route('homepage') }}">
            <span class="rm-brand-mark"><i class="fas fa-car-side" aria-hidden="true"></i></span>
            {{ $rentalSettings['name'] ?? 'Rental Mobil' }}
          </a>
          <p class="mt-3 mb-0">Sewa mobil harian dengan booking online, pembayaran jelas, dan unit terpantau GPS selama masa sewa.</p>
        </div>
        <div class="col-md-2">
          <h6>Menu</h6>
          <ul class="list-unstyled">
            <li><a href="{{ route('homepage') }}">Beranda</a></li>
            <li><a href="{{ route('about') }}">Tentang Kami</a></li>
            <li><a href="{{ route('blog') }}">Blog</a></li>
            <li><a href="{{ route('contact') }}">Kontak</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6>Layanan</h6>
          <ul class="list-unstyled">
            <li><a href="{{ route('homepage') }}">Katalog Mobil</a></li>
            @auth
              <li><a href="{{ route('orders.index') }}">Booking Saya</a></li>
              <li><a href="{{ route('notifications.index') }}">Notifikasi</a></li>
            @else
              <li><a href="{{ route('login') }}">Login</a></li>
              <li><a href="{{ route('register') }}">Daftar Akun</a></li>
            @endauth
          </ul>
        </div>
        <div class="col-md-3">
          <h6>Hubungi Kami</h6>
          <ul class="list-unstyled">
            @if(!empty($rentalSettings['address']))<li><i class="fas fa-map-marker-alt me-2" aria-hidden="true"></i>{{ $rentalSettings['address'] }}</li>@endif
            @if(!empty($rentalSettings['whatsapp']))<li><i class="fab fa-whatsapp me-2" aria-hidden="true"></i>{{ $rentalSettings['whatsapp'] }}</li>@endif
            @if(!empty($rentalSettings['phone']))<li><i class="fas fa-phone me-2" aria-hidden="true"></i>{{ $rentalSettings['phone'] }}</li>@endif
            @if(!empty($rentalSettings['email']))<li><i class="fas fa-envelope me-2" aria-hidden="true"></i>{{ $rentalSettings['email'] }}</li>@endif
            @if(!empty($rentalSettings['operating_hours']))<li><i class="fas fa-clock me-2" aria-hidden="true"></i>{{ $rentalSettings['operating_hours'] }}</li>@endif
            @if(empty($rentalSettings['address']) && empty($rentalSettings['whatsapp']) && empty($rentalSettings['email']))
              <li>Info kontak dapat diatur admin di menu Pengaturan.</li>
            @endif
          </ul>
        </div>
      </div>
    </div>
    <div class="rm-copy">
      <div class="container py-3 d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} {{ $rentalSettings['name'] ?? 'Rental Mobil' }}. Seluruh hak cipta dilindungi.</span>
        <span>Booking online &middot; Tracking GPS</span>
      </div>
    </div>
  </footer>

  @include('partials.bottom-nav')
  @include('partials.pwa-install')
    @stack('scripts')
</body>
</html>
