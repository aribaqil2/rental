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
- Pelanggan: daftar sendiri lewat halaman Register.

Seeder admin idempotent: menjalankan ulang tidak menggandakan akun dan tidak menimpa password yang sudah diganti. Data demo (6 mobil dan 2 pesan contoh) hanya masuk bila `DemoDataSeeder` dijalankan manual dan aman dijalankan berulang.

## Test

```bash
php artisan test
```

## Roadmap

- **Fase 2 — booking dan pembayaran:** ketersediaan mobil per tanggal, pemesanan, status sewa, pembayaran/deposit, denda keterlambatan, data pelanggan dan dokumen.
- **Fase 3 — tracking GPS:** posisi kendaraan dari GPS tracker atau HP driver dengan token per mobil, peta admin, riwayat perjalanan, status online/offline, dan mode simulasi demo.
- **Fase 4 — operasional:** notifikasi WhatsApp/email, laporan pendapatan dan utilisasi, pengaturan perusahaan, dan panduan deployment.
