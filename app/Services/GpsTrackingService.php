<?php

namespace App\Services;

use App\Models\Car;
use App\Models\VehicleLocation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Logika tracking GPS: autentikasi token per mobil, pencatatan posisi,
 * posisi terakhir, riwayat hari ini, dan simulasi demo.
 */
class GpsTrackingService
{
    /** Cari mobil dari token GPS polos; token hanya disimpan sebagai hash SHA-256. */
    public function carFromToken(?string $token): ?Car
    {
        if (! $token) {
            return null;
        }

        return Car::where('gps_token_hash', hash('sha256', $token))->first();
    }

    public function record(Car $car, array $data, string $source): VehicleLocation
    {
        return VehicleLocation::create([
            'car_id' => $car->id,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'speed' => $data['speed'] ?? null,
            'heading' => $data['heading'] ?? null,
            'accuracy' => $data['accuracy'] ?? null,
            'source' => $source,
            'recorded_at' => isset($data['recorded_at'])
                ? Carbon::parse($data['recorded_at'])
                : now(),
        ]);
    }

    /** Posisi terakhir tiap mobil untuk peta admin. */
    public function latestPositions(): Collection
    {
        return Car::with('latestLocation')->orderBy('nama_mobil')->get()
            ->map(fn (Car $car) => $this->positionPayload($car));
    }

    /** Riwayat perjalanan satu mobil pada hari ini (waktu aplikasi). */
    public function historyToday(Car $car): Collection
    {
        return $car->locations()
            ->whereDate('recorded_at', now()->toDateString())
            ->orderBy('recorded_at')
            ->get()
            ->map(fn (VehicleLocation $lokasi) => [
                'latitude' => $lokasi->latitude,
                'longitude' => $lokasi->longitude,
                'speed' => $lokasi->speed,
                'recorded_at' => $lokasi->recorded_at->toIso8601String(),
            ]);
    }

    public function positionPayload(Car $car): array
    {
        $lokasi = $car->latestLocation;

        return [
            'car_id' => $car->id,
            'nama_mobil' => $car->nama_mobil,
            'status' => $car->status,
            'has_token' => $car->gps_token_hash !== null,
            'latitude' => $lokasi?->latitude,
            'longitude' => $lokasi?->longitude,
            'speed' => $lokasi?->speed,
            'heading' => $lokasi?->heading,
            'source' => $lokasi?->source,
            'online' => $lokasi?->isOnline() ?? false,
            'recorded_at' => $lokasi?->recorded_at?->toIso8601String(),
            'recorded_label' => $lokasi?->recorded_at?->diffForHumans(),
        ];
    }

    /**
     * Satu langkah simulasi: gerakkan tiap mobil sedikit dari posisi
     * terakhirnya, atau mulai di sekitar Cilacap bila belum punya posisi.
     * Mengembalikan jumlah mobil yang digerakkan.
     */
    public function simulateStep(): int
    {
        $pusatLat = (float) config('rental.gps.center_latitude', -7.718);
        $pusatLng = (float) config('rental.gps.center_longitude', 109.015);
        $jumlah = 0;

        foreach (Car::with('latestLocation')->get() as $index => $car) {
            $terakhir = $car->latestLocation;
            $lat = $terakhir?->latitude ?? $pusatLat + ($index * 0.004);
            $lng = $terakhir?->longitude ?? $pusatLng + ($index * 0.004);

            $this->record($car, [
                'latitude' => round($lat + random_int(-8, 8) / 10000, 7),
                'longitude' => round($lng + random_int(-8, 8) / 10000, 7),
                'speed' => random_int(0, 45),
                'heading' => random_int(0, 359),
                'accuracy' => random_int(5, 25),
            ], VehicleLocation::SOURCE_SIMULATION);
            $jumlah++;
        }

        return $jumlah;
    }
}
