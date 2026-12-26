{{-- Meta dan tautan PWA: manifest, ikon, warna tema. --}}
<link rel="manifest" href="{{ route('pwa.manifest') }}">
<meta name="theme-color" content="#0e2a47">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="{{ $rentalSettings['name'] ?? 'Rental Mobil' }}">
<link rel="apple-touch-icon" href="{{ route('pwa.icon', 'apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ route('pwa.icon', 'icon-192.png') }}">
