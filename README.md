# Rental Mobil

Aplikasi katalog rental mobil berbasis Laravel 12. Pengunjung dapat melihat daftar dan detail mobil serta mengirim pesan kontak; admin mengelola data mobil dan pesan masuk dari dashboard.

## Fitur saat ini (Fase 1)

- Katalog mobil publik: daftar mobil, detail per mobil, halaman tentang, blog, dan kontak.
- Form kontak tersimpan sebagai pesan dan dapat dilihat/dihapus admin.
- Login, register, logout, dan reset password (laravel/ui).
- Area admin terlindungi middleware `auth` + `is_admin`: dashboard ringkasan, CRUD mobil dengan upload gambar dan slug unik, ganti gambar, serta daftar pesan.
- Seeder admin idempotent dan seeder data demo terpisah.
- Test fitur untuk keamanan admin, CRUD mobil, pesan, auth, dan halaman publik.

Booking, pembayaran, dan tracking GPS belum termasuk Fase 1; lihat roadmap di bawah.

## Prasyarat

- PHP 8.2 atau lebih baru (teruji PHP 8.3; laptop pengembangan PHP 8.5)
- Composer 2
- Node.js 20+ dan npm
- MySQL/MariaDB untuk pemakaian lokal, atau SQLite untuk uji cepat

## Menjalankan lokal dengan MySQL (Arch Linux)

Satu urutan perintah dari clone sampai aplikasi berjalan. Sesuaikan password MySQL bila root Anda memakai password.

```bash
cd ~/Downloads/aplikasi
git clone https://github.com/aribaqil2/rental.git
cd rental
composer install
cp .env.example .env
mysql -u root -e "CREATE DATABASE IF NOT EXISTS rental;"
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/' .env
sed -i 's/^DB_HOST=.*/DB_HOST=127.0.0.1/' .env
sed -i 's/^DB_PORT=.*/DB_PORT=3306/' .env
sed -i 's/^DB_DATABASE=.*/DB_DATABASE=rental/' .env
sed -i 's/^DB_USERNAME=.*/DB_USERNAME=root/' .env
sed -i 's/^DB_PASSWORD=.*/DB_PASSWORD=/' .env
php artisan key:generate
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder
npm install
npm run build
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`. Berhasil bila katalog mobil tampil dan `php artisan test` hijau.

Untuk SQLite cepat: ubah `DB_CONNECTION=sqlite`, buat file `database/database.sqlite`, lalu jalankan migrasi dan seeder yang sama.

## Akun

- Admin: `admin@rental.test` / `password` — segera ganti setelah login pertama.
- Pelanggan: daftar sendiri lewat halaman Register, atau akun demo `pelanggan@rental.test` / `password` dari DemoDataSeeder.

Seeder admin idempotent: menjalankan ulang tidak menggandakan akun dan tidak menimpa password yang sudah diganti. Data demo (6 mobil dan 2 pesan contoh) hanya masuk bila `DemoDataSeeder` dijalankan manual dan aman dijalankan berulang.

## Test

```bash
php artisan test
```

## Booking dan Pembayaran (Fase 2)

Pelanggan login, membuka detail mobil, lalu menekan **Booking Mobil**. Sistem menolak tanggal masa lalu, tanggal kembali yang tidak setelah tanggal ambil, mobil tidak tersedia, dan rentang tanggal yang tumpang tindih dengan booking aktif lain. Total dihitung dari durasi hari x harga snapshot + deposit (`RENTAL_DEPOSIT`, bawaan Rp500.000). Dokumen KTP/SIM dan bukti pembayaran disimpan privat, hanya pemilik booking dan admin yang dapat mengunduhnya.

Admin mengelola booking di menu **Booking**: konfirmasi/tolak, tandai mobil diambil, tandai selesai. Keterlambatan dikenai denda `RENTAL_LATE_FEE_PER_DAY` per hari (bawaan Rp100.000) dan deposit dikembalikan setelah dikurangi denda. Status mobil mengikuti booking yang sedang berjalan.

Pembayaran dapat berupa transfer/QRIS/tunai dengan unggah bukti lalu diverifikasi admin, atau QRIS/Midtrans. Tanpa `MIDTRANS_SERVER_KEY` di `.env`, tombol Midtrans berjalan sebagai **simulasi** dan langsung tercatat lunas untuk demo. Untuk Midtrans sungguhan isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, dan `MIDTRANS_IS_PRODUCTION`, lalu arahkan callback Midtrans ke `POST /midtrans/callback`. Rekening transfer diatur lewat `RENTAL_BANK_NAME`, `RENTAL_BANK_ACCOUNT`, dan `RENTAL_BANK_HOLDER`. Invoice booking dapat dicetak dari halaman detail booking.

Notifikasi dalam aplikasi muncul untuk admin saat booking baru dan untuk pelanggan saat status/pembayaran berubah. Email hanya dikirim bila mailer terkonfigurasi selain `log`/`array`.


## Tracking GPS (Fase 3)

Admin membuka menu **Tracking GPS** untuk melihat peta (Leaflet + OpenStreetMap, tanpa API key) posisi terakhir semua mobil, status online/offline (online bila data terakhir <= `RENTAL_GPS_ONLINE_MINUTES`, bawaan 5 menit), kecepatan, dan riwayat perjalanan hari ini dengan mengklik nama mobil. Peta diperbarui otomatis tiap 10 detik. Pelanggan hanya dapat melihat posisi mobil pada booking **ongoing** miliknya sendiri di detail booking; publik tidak bisa melihat posisi apa pun.

### Token GPS per mobil

Di halaman Tracking GPS, admin menekan **Buat Token GPS** pada mobil. Token polos hanya ditampilkan sekali dan di database hanya disimpan hash SHA-256-nya. Membuat token baru langsung menonaktifkan token lama. Perlakukan token seperti kata sandi mobil tersebut: jangan dibagikan ke publik, dan ganti bila bocor.

### Menghubungkan GPS tracker asli

Tracker (atau gateway-nya) mengirim HTTP POST JSON ke endpoint aplikasi. Contoh dengan curl:

```bash
curl -X POST https://domain-anda.example/api/gps/locations \
  -H "Content-Type: application/json" \
  -H "X-GPS-Token: TOKEN-DARI-ADMIN" \
  -d '{"latitude": -7.718, "longitude": 109.015, "speed": 32, "heading": 90, "source": "gps_tracker"}'
```

Kolom: `latitude` (-90..90) dan `longitude` (-180..180) wajib; `speed` km/jam, `heading` derajat, `accuracy` meter, `recorded_at` waktu posisi (ISO 8601) opsional. Token salah dibalas `401`, data tidak valid `422`. Untuk mengirim banyak posisi sekaligus (mis. setelah tracker offline) gunakan `POST /api/gps/locations/batch` dengan `{"locations": [ {...}, {...} ]}` maksimal 100 posisi. Header `Authorization: Bearer TOKEN` juga diterima selain `X-GPS-Token`.

Catatan jujur: GPS asli tetap butuh sumber lokasi, yaitu alat GPS tracker yang terpasang di mobil atau HP driver yang berbagi lokasi. Aplikasi ini menerima dan menampilkan datanya; tanpa alat/HP tersebut tidak ada posisi yang masuk.

### HP driver

Driver login lalu membuka `/driver/lokasi`, memasukkan token GPS mobil dari admin, dan menekan **Mulai Berbagi Lokasi**. Halaman memakai geolocation browser dan mengirim posisi berkala dengan `source: driver_phone`. Di produksi halaman ini **wajib HTTPS**, karena browser hanya mengizinkan geolocation pada koneksi aman (localhost dikecualikan untuk uji coba). Ada juga form kirim posisi manual untuk pengujian.

### Simulasi demo

`DemoDataSeeder` memberi posisi contoh sekitar Cilacap untuk 6 mobil demo. Gerakkan posisinya agar peta hidup:

```bash
php artisan gps:simulate --once
php artisan gps:simulate --interval=5 --steps=60
```

Posisi simulasi ditandai `source: simulation` sehingga tidak tercampur dengan data GPS asli.


## Operasional (Fase 4)

- **Notifikasi WhatsApp (Fonnte):** booking baru diteruskan ke nomor WhatsApp admin, perubahan status dan pembayaran terverifikasi ke WhatsApp penyewa, serta pengingat pengembalian H-1 dan keterlambatan lewat perintah terjadwal `php artisan rental:reminders` (harian 07.00, butuh cron `schedule:run`). Hanya aktif bila `FONNTE_TOKEN` diisi di `.env`; tanpa token pesan hanya tercatat sebagai simulasi di log dan tidak menimbulkan error. Nomor WhatsApp admin diatur di halaman Pengaturan.
- **Laporan admin:** menu **Laporan** menampilkan pendapatan dari pembayaran lunas, booking per status, denda terkumpul, mobil terlaris, dan utilisasi mobil per periode (bawaan bulan berjalan, bisa rentang tanggal), lengkap dengan ekspor CSV.
- **Pengaturan rental:** menu **Pengaturan** untuk nama, alamat, telepon/WhatsApp, email, jam operasional, syarat sewa, rekening transfer, deposit, dan denda per hari. Nilai awal dari `config/rental.php`/`.env`, tersimpan di tabel `settings`, dan dipakai halaman publik, kontak, invoice, serta perhitungan booking.
- **Katalog publik:** filter status, transmisi, minimal kursi, dan urut harga; syarat sewa dan info kontak tampil dari pengaturan.
- **Keamanan produksi:** security headers, `SESSION_SECURE_COOKIE` lewat `.env`, dan throttle percobaan login.
- **Deployment:** lihat `DEPLOYMENT.md` (Docker dan manual Ubuntu/nginx/HTTPS, cron scheduler, backup, checklist go-live). Endpoint `GET /health` untuk pemeriksaan kesehatan.

## Aplikasi HP (PWA)

Aplikasi ini adalah Progressive Web App (PWA): bisa dipasang di layar utama HP seperti aplikasi, tampil layar penuh, punya navigasi bawah khusus HP, dan halaman katalog yang pernah dibuka tetap bisa dilihat saat koneksi putus. Tidak perlu Android Studio dan tidak perlu Play Store.

Syarat utama: website harus online dengan **HTTPS** (misalnya `https://rental.cereaktive.online`). Di `localhost` PWA juga bisa diuji karena browser mengecualikan localhost dari syarat HTTPS.

### Pasang di Android (Chrome)

1. Buka alamat website rental di Chrome.
2. Ketuk tombol **Pasang Aplikasi** yang muncul di bagian bawah layar, atau menu titik tiga Chrome lalu **Instal aplikasi** / **Tambahkan ke Layar utama**.
3. Ikon aplikasi muncul di layar utama; buka dari ikon itu untuk tampilan layar penuh.

### Pasang di iPhone (Safari)

1. Buka alamat website rental di Safari (harus Safari, bukan browser lain).
2. Ketuk tombol **Bagikan**, lalu **Tambahkan ke Layar Utama**, lalu **Tambah**.
3. Ikon aplikasi muncul di layar utama.

Banner tawaran pasang hanya muncul sekali; bila ditutup, pilihan itu diingat dan banner tidak mengganggu lagi.

### Keamanan dan keterbatasan

- Service worker hanya meng-cache aset statis dan halaman publik. Halaman admin, booking, pembayaran, notifikasi, login, halaman driver, dan API GPS **tidak pernah di-cache**, jadi data pribadi tidak basi dan tidak tersimpan di HP.
- GPS driver dari browser berhenti bila aplikasi/browser ditutup; PWA tidak bisa tracking latar belakang. Untuk pantauan terus-menerus gunakan alat GPS tracker di mobil.
- Notifikasi push di iPhone terbatas dan butuh iOS versi baru serta aplikasi terpasang di layar utama; notifikasi WhatsApp dan dalam aplikasi tetap jalan seperti biasa.
- Booking dan pembayaran tetap membutuhkan koneksi internet.

### Lanjut ke APK tanpa Android Studio

Bila nanti perlu file APK atau masuk Play Store, PWA ini bisa dibungkus menjadi aplikasi Android memakai TWA (Trusted Web Activity) atau Capacitor, dan proses build-nya dijalankan di cloud, misalnya GitHub Actions, sehingga laptop tidak perlu menjalankan Android Studio. Syaratnya website sudah online HTTPS dan `/.well-known/assetlinks.json` diisi sidik jari sertifikat penandatangan APK.
