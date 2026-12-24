<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Services\GpsTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(private GpsTrackingService $gps) {}

    public function index(): View
    {
        return view('admin.tracking.index', [
            'cars' => Car::orderBy('nama_mobil')->get(),
            'centerLatitude' => config('rental.gps.center_latitude'),
            'centerLongitude' => config('rental.gps.center_longitude'),
        ]);
    }

    /** Data polling peta: posisi terakhir semua mobil + riwayat hari ini per mobil. */
    public function data(): JsonResponse
    {
        $cars = Car::with('latestLocation')->orderBy('nama_mobil')->get();

        return response()->json([
            'positions' => $cars->map(fn (Car $car) => $this->gps->positionPayload($car)),
            'history' => $cars->mapWithKeys(fn (Car $car) => [
                $car->id => $this->gps->historyToday($car),
            ]),
        ]);
    }

    /** Buat/ganti token GPS mobil; token polos hanya ditampilkan sekali. */
    public function regenerateToken(Car $car): RedirectResponse
    {
        $token = $car->generateGpsToken();

        return back()
            ->with('message', 'Token GPS baru untuk '.$car->nama_mobil.' dibuat. Salin sekarang, token tidak ditampilkan lagi.')
            ->with('gps_token', $token)
            ->with('gps_token_car', $car->nama_mobil);
    }
}
