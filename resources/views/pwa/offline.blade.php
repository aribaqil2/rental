<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#0e2a47">
  <title>Tidak Ada Koneksi — {{ $rentalSettings['name'] ?? 'Rental Mobil' }}</title>
  <link rel="stylesheet" href="{{ asset('css/rental-ui.css') }}">
</head>
<body>
  <main class="rm-offline">
    <span class="rm-offline-icon"><i class="fas fa-wifi" aria-hidden="true"></i></span>
    <h1>Anda sedang offline</h1>
    <p>Koneksi internet terputus. Katalog yang pernah dibuka mungkin masih bisa dilihat,
       tetapi booking dan pembayaran membutuhkan koneksi.</p>
    <p>
      <a class="btn btn-primary" href="{{ route('homepage') }}">Coba lagi</a>
    </p>
  </main>
</body>
</html>
