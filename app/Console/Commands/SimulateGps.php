<?php

namespace App\Console\Commands;

use App\Services\GpsTrackingService;
use Illuminate\Console\Command;

/**
 * Simulasi pergerakan mobil demo agar peta tracking hidup saat demo.
 * Contoh: php artisan gps:simulate --once
 *         php artisan gps:simulate --interval=5 --steps=60
 */
class SimulateGps extends Command
{
    protected $signature = 'gps:simulate {--once : Satu langkah saja} {--interval=5 : Detik antar langkah} {--steps=60 : Jumlah langkah bila tanpa --once}';

    protected $description = 'Gerakkan posisi simulasi mobil demo untuk peta tracking GPS';

    public function handle(GpsTrackingService $gps): int
    {
        $langkah = $this->option('once') ? 1 : max(1, (int) $this->option('steps'));
        $interval = max(1, (int) $this->option('interval'));

        for ($i = 1; $i <= $langkah; $i++) {
            $jumlah = $gps->simulateStep();
            if ($jumlah === 0) {
                $this->warn('Belum ada mobil. Jalankan DemoDataSeeder dulu.');

                return self::SUCCESS;
            }
            $this->info("Langkah {$i}: posisi {$jumlah} mobil diperbarui (simulasi).");
            if ($i < $langkah) {
                sleep($interval);
            }
        }

        return self::SUCCESS;
    }
}
