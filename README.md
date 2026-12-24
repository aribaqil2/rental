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

## Roadmap

- **Fase 3 — tracking GPS:** posisi kendaraan dari GPS tracker atau HP driver dengan token per mobil, peta admin, riwayat perjalanan, status online/offline, dan mode simulasi demo.
- **Fase 4 — operasional:** notifikasi WhatsApp/email, laporan pendapatan dan utilisasi, pengaturan perusahaan, dan panduan deployment.
