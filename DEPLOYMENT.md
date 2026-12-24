# Panduan Deployment Aplikasi Rental

Dua cara: Docker (paling ringkas) atau manual di Ubuntu dengan nginx.
Contoh domain: `rental.cereaktive.online`. HTTPS wajib untuk halaman
driver GPS (`/driver/lokasi`) karena geolocation browser hanya jalan
pada koneksi aman.

## Persiapan .env produksi

Salin `.env.example` menjadi `.env`, lalu sesuaikan:

```dotenv
APP_NAME="Rental Mobil"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://rental.cereaktive.online
SESSION_SECURE_COOKIE=true

DB_CONNECTION=mysql
DB_HOST=mysql            # manual: 127.0.0.1
DB_PORT=3306
DB_DATABASE=rental
DB_USERNAME=rental
DB_PASSWORD=<redacted>
DB_ROOT_PASSWORD=<redacted>   # hanya untuk Docker

QUEUE_CONNECTION=database

# Opsional
FONNTE_TOKEN=
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=true
```

Jangan pernah membagikan isi `.env`, token Fonnte, atau server key
Midtrans ke siapa pun.

## Cara 1: Docker

Prasyarat: Docker dan Docker Compose di server.

```bash
git clone https://github.com/aribaqil2/rental.git
cd rental
cp .env.example .env
# edit .env seperti di atas (DB_HOST=mysql)
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force   # admin awal
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
curl http://127.0.0.1:8080/health
```

Layanan yang berjalan: `web` (nginx, port `APP_PORT` bawaan 8080),
`app` (PHP-FPM), `mysql`, `queue` (worker), dan `scheduler`
(menjalankan `schedule:run` tiap menit, termasuk pengingat WhatsApp
`rental:reminders` pukul 07.00).

Pasang reverse proxy HTTPS di depan port 8080, misalnya Caddy,
nginx host, atau Cloudflare Tunnel, lalu arahkan DNS
`rental.cereaktive.online` ke server.

Login admin awal `admin@rental.test` / `password` — **segera ganti
passwordnya** setelah login pertama. Jangan jalankan `DemoDataSeeder`
di produksi.

### Update versi (Docker)

```bash
git pull origin main
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan config:cache
```

### Backup database (Docker)

```bash
docker compose exec mysql sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" rental' > backup-rental-$(date +%F).sql
```

Simpan file backup di luar server secara berkala.

## Cara 2: Manual Ubuntu + nginx

Prasyarat: Ubuntu 24.04, PHP 8.2+ (ekstensi mbstring, xml, curl, zip,
mysql, gd, bcmath, intl), Composer, Node 22, MySQL/MariaDB, nginx.

```bash
sudo apt update
sudo apt install -y nginx mysql-server php8.3-fpm php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath php8.3-intl unzip git
# Composer dan Node dipasang mengikuti panduan resminya.

sudo mysql -e "CREATE DATABASE rental; CREATE USER 'rental'@'localhost' IDENTIFIED BY 'password-kuat'; GRANT ALL ON rental.* TO 'rental'@'localhost';"

git clone https://github.com/aribaqil2/rental.git /var/www/rental
cd /var/www/rental
composer install --no-dev --optimize-autoloader
cp .env.example .env   # edit: produksi, DB_HOST=127.0.0.1, SESSION_SECURE_COOKIE=true
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
npm ci && npm run build
php artisan storage:link
php artisan config:cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

Contoh server block nginx (sesuaikan `php8.3-fpm.sock`):

```nginx
server {
    listen 80;
    server_name rental.cereaktive.online;
    root /var/www/rental/public;
    index index.php;
    client_max_body_size 10m;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan HTTPS dengan Certbot:

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d rental.cereaktive.online
```

Queue worker dan scheduler:

```bash
# Queue: jalankan sebagai service systemd atau supervisor
php artisan queue:work --tries=3 --timeout=90

# Scheduler: tambahkan ke crontab user www-data / deploy
* * * * * cd /var/www/rental && php artisan schedule:run >> /dev/null 2>&1
```

### Backup database (manual)

```bash
mysqldump -u rental -p rental > backup-rental-$(date +%F).sql
```

### Update versi (manual)

```bash
cd /var/www/rental
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci && npm run build
php artisan config:cache
```

## Pemeriksaan kesehatan

`GET /health` membalas `{"status":"ok","database":"ok"}` tanpa data
sensitif; gunakan untuk monitoring/uptime check.

## Checklist go-live

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` https yang benar
- [ ] `SESSION_SECURE_COOKIE=true` dan HTTPS aktif (wajib untuk GPS driver)
- [ ] Password admin awal sudah diganti; data demo tidak dijalankan
- [ ] Pengaturan rental diisi admin: nama, alamat, WhatsApp, rekening,
      deposit, denda, syarat sewa
- [ ] `FONNTE_TOKEN` diisi bila notifikasi WhatsApp ingin aktif,
      nomor WhatsApp admin diisi di Pengaturan
- [ ] Midtrans: server/client key produksi dan callback
      `https://rental.cereaktive.online/midtrans/callback`
- [ ] Token GPS dibuat per mobil dan dimasukkan ke tracker/HP driver
- [ ] Queue worker dan cron scheduler berjalan
- [ ] Backup database terjadwal dan tersimpan di luar server
- [ ] `/health` membalas ok dari luar
