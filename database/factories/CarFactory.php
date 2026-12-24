<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        $nama = fake()->unique()->randomElement([
            'Toyota Avanza', 'Daihatsu Xenia', 'Honda Brio', 'Suzuki Ertiga',
            'Mitsubishi Xpander', 'Toyota Innova', 'Honda Mobilio', 'Daihatsu Sigra',
        ]).' '.fake()->unique()->numberBetween(100, 999);

        return [
            'nama_mobil' => $nama,
            'slug' => Car::slugUnik($nama),
            'harga_sewa' => fake()->numberBetween(200000, 700000),
            'gambar' => 'img/demo-mobil.jpg',
            'bahan_bakar' => 'Bensin',
            'jumlah_kursi' => 7,
            'transmisi' => 'manual',
            'status' => 'tersedia',
            'deskripsi' => 'Mobil contoh untuk pengujian.',
            'p3k' => true,
            'charger' => true,
            'audio' => true,
            'ac' => true,
        ];
    }
}
