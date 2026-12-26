{{-- Navigasi bawah khusus HP. Admin mendapat menu operasional,
     pelanggan dan tamu mendapat menu katalog dan booking. --}}
@auth
  @if(auth()->user()->is_admin)
    <nav class="rm-bottom-nav" aria-label="Navigasi admin">
      <a href="{{ route('admin.dashboard.index') }}" class="{{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt" aria-hidden="true"></i><span>Dashboard</span>
      </a>
      <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check" aria-hidden="true"></i><span>Booking</span>
      </a>
      <a href="{{ route('admin.tracking.index') }}" class="{{ request()->routeIs('admin.tracking.*') ? 'active' : '' }}">
        <i class="fas fa-map-marked-alt" aria-hidden="true"></i><span>GPS</span>
      </a>
      <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="fas fa-chart-line" aria-hidden="true"></i><span>Laporan</span>
      </a>
      <a href="{{ route('homepage') }}" class="{{ request()->routeIs('homepage') ? 'active' : '' }}">
        <i class="fas fa-car-side" aria-hidden="true"></i><span>Katalog</span>
      </a>
    </nav>
  @else
    <nav class="rm-bottom-nav" aria-label="Navigasi utama">
      <a href="{{ route('homepage') }}" class="{{ request()->routeIs('homepage') ? 'active' : '' }}">
        <i class="fas fa-home" aria-hidden="true"></i><span>Beranda</span>
      </a>
      <a href="{{ route('homepage') }}#katalog" class="{{ request()->routeIs('detail') ? 'active' : '' }}">
        <i class="fas fa-car-side" aria-hidden="true"></i><span>Mobil</span>
      </a>
      <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check" aria-hidden="true"></i><span>Booking</span>
      </a>
      <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
        <i class="fas fa-bell" aria-hidden="true"></i><span>Notifikasi</span>
        @if(auth()->user()->unreadNotifications->count())
          <span class="rm-bottom-nav-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
        @endif
      </a>
      <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">
        <i class="fas fa-user" aria-hidden="true"></i><span>Akun</span>
      </a>
    </nav>
  @endif
@else
  <nav class="rm-bottom-nav" aria-label="Navigasi utama">
    <a href="{{ route('homepage') }}" class="{{ request()->routeIs('homepage') ? 'active' : '' }}">
      <i class="fas fa-home" aria-hidden="true"></i><span>Beranda</span>
    </a>
    <a href="{{ route('homepage') }}#katalog" class="{{ request()->routeIs('detail') ? 'active' : '' }}">
      <i class="fas fa-car-side" aria-hidden="true"></i><span>Mobil</span>
    </a>
    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
      <i class="fas fa-calendar-check" aria-hidden="true"></i><span>Booking</span>
    </a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">
      <i class="fas fa-phone" aria-hidden="true"></i><span>Kontak</span>
    </a>
    <a href="{{ route('login') }}" class="{{ request()->routeIs('login', 'register') ? 'active' : '' }}">
      <i class="fas fa-user" aria-hidden="true"></i><span>Login</span>
    </a>
  </nav>
@endauth
