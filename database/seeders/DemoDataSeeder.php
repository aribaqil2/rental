<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Message;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk uji coba lokal. Idempotent dan hanya dijalankan manual:
 * php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $mobil = [
            ['Toyota Avanza 1.5 G', 350000, 'Bensin', 7, 'manual', 'tersedia'],
            ['Daihatsu Xenia 1.3 R', 300000, 'Bensin', 7, 'manual', 'tersedia'],
            ['Honda Brio Satya', 250000, 'Bensin', 5, 'otomatis', 'tersedia'],
            ['Toyota Innova Reborn', 600000, 'Diesel', 7, 'otomatis', 'tidak tersedia'],
            ['Suzuki Ertiga Hybrid', 325000, 'Bensin', 7, 'otomatis', 'tersedia'],
            ['Mitsubishi Xpander', 375000, 'Bensin', 7, 'otomatis', 'tersedia'],
        ];

        foreach ($mobil as [$nama, $harga, $bahanBakar, $kursi, $transmisi, $status]) {
            $mobilAda = Car::where('nama_mobil', $nama)->first();

            Car::updateOrCreate(
                ['nama_mobil' => $nama],
                [
                    'slug' => $mobilAda?->slug ?? Car::slugUnik($nama),
                    'harga_sewa' => $harga,
                    'gambar' => 'img/demo-mobil.jpg',
                    'bahan_bakar' => $bahanBakar,
                    'jumlah_kursi' => $kursi,
                    'transmisi' => $transmisi,
                    'status' => $status,
                    'deskripsi' => $nama.' contoh untuk uji coba katalog rental, kondisi terawat dan siap jalan.',
                    'p3k' => true,
                    'charger' => true,
                    'audio' => true,
                    'ac' => true,
                ]
            );
        }

        $pesan = [
            ['Budi Santoso', 'budi@example.test', 'Sewa Avanza akhir pekan', 'Halo, apakah Avanza tersedia Sabtu dan Minggu ini?'],
            ['Sari Wulandari', 'sari@example.test', 'Sewa dengan sopir', 'Apakah bisa sewa Innova dengan sopir untuk perjalanan ke Purwokerto?'],
        ];

        foreach ($pesan as [$nama, $email, $subject, $isi]) {
            Message::firstOrCreate(
                ['email' => $email, 'subject' => $subject],
                ['nama' => $nama, 'pesan' => $isi]
            );
        }
    }
}
