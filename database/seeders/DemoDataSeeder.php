<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Message;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\VehicleLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
        $pelanggan = User::firstOrCreate(
            ['email' => 'pelanggan@rental.test'],
            ['name' => 'Budi Santoso', 'password' => Hash::make('password')]
        );

        $avanza = Car::where('nama_mobil', 'Toyota Avanza 1.5 G')->first();
        $brio = Car::where('nama_mobil', 'Honda Brio Satya')->first();

        if ($avanza) {
            $booking = Order::firstOrCreate(
                ['booking_code' => 'RNT-DEMO-001'],
                [
                    'user_id' => $pelanggan->id,
                    'car_id' => $avanza->id,
                    'customer_name' => 'Budi Santoso',
                    'customer_phone' => '081234567890',
                    'customer_address' => 'Cilacap, Jawa Tengah',
                    'pickup_at' => now()->addDays(3)->setTime(9, 0),
                    'return_at' => now()->addDays(5)->setTime(9, 0),
                    'duration_days' => 2,
                    'price_per_day' => $avanza->harga_sewa,
                    'subtotal' => 2 * $avanza->harga_sewa,
                    'deposit' => 500000,
                    'total' => 2 * $avanza->harga_sewa + 500000,
                    'status' => Order::STATUS_CONFIRMED,
                ]
            );
            Payment::firstOrCreate(
                ['order_id' => $booking->id, 'reference' => 'DEMO-TRANSFER-001'],
                ['method' => 'transfer', 'amount' => $booking->total, 'status' => Payment::STATUS_PAID, 'paid_at' => now()]
            );
        }

        if ($brio) {
            Order::firstOrCreate(
                ['booking_code' => 'RNT-DEMO-002'],
                [
                    'user_id' => $pelanggan->id,
                    'car_id' => $brio->id,
                    'customer_name' => 'Budi Santoso',
                    'customer_phone' => '081234567890',
                    'customer_address' => 'Cilacap, Jawa Tengah',
                    'pickup_at' => now()->addDays(7)->setTime(8, 0),
                    'return_at' => now()->addDays(8)->setTime(8, 0),
                    'duration_days' => 1,
                    'price_per_day' => $brio->harga_sewa,
                    'subtotal' => $brio->harga_sewa,
                    'deposit' => 500000,
                    'total' => $brio->harga_sewa + 500000,
                    'status' => Order::STATUS_PENDING,
                ]
            );
        }

        // Posisi contoh sekitar Cilacap agar peta tracking langsung hidup.
        // Gerakkan dengan: php artisan gps:simulate --once
        $posisiDemo = [
            'Toyota Avanza 1.5 G' => [-7.7180, 109.0150],
            'Daihatsu Xenia 1.3 R' => [-7.7250, 109.0220],
            'Honda Brio Satya' => [-7.7100, 109.0080],
            'Toyota Innova Reborn' => [-7.7320, 109.0300],
            'Suzuki Ertiga Hybrid' => [-7.7050, 109.0200],
            'Mitsubishi Xpander' => [-7.7200, 109.0350],
        ];
        foreach ($posisiDemo as $nama => [$lat, $lng]) {
            $car = Car::where('nama_mobil', $nama)->first();
            if ($car) {
                VehicleLocation::firstOrCreate(
                    ['car_id' => $car->id, 'source' => VehicleLocation::SOURCE_SIMULATION, 'latitude' => $lat, 'longitude' => $lng],
                    ['speed' => 0, 'heading' => 0, 'accuracy' => 10, 'recorded_at' => now()]
                );
            }
        }

    }
}
