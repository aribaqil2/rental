<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed dasar yang aman untuk semua lingkungan: akun admin awal saja.
     * Data contoh mobil dan pesan ada di DemoDataSeeder dan hanya
     * dijalankan manual: php artisan db:seed --class=DemoDataSeeder
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
    }
}
