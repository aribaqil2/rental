<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VehicleLocation;
use App\Services\GpsTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Penerima posisi dari GPS tracker di mobil atau HP driver.
 * Autentikasi memakai token per mobil pada header X-GPS-Token
 * (atau Authorization: Bearer <token>).
 */
class GpsLocationController extends Controller
{
    public function __construct(private GpsTrackingService $gps) {}

    public function store(Request $request): JsonResponse
    {
        $car = $this->gps->carFromToken($this->token($request));
        if (! $car) {
            return response()->json(['message' => 'Token GPS tidak valid.'], 401);
        }

        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data posisi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $lokasi = $this->gps->record($car, $data, $data['source'] ?? VehicleLocation::SOURCE_GPS_TRACKER);

        return response()->json([
            'message' => 'Posisi tersimpan.',
            'car_id' => $car->id,
            'recorded_at' => $lokasi->recorded_at->toIso8601String(),
        ], 201);
    }

    /** Kirim banyak posisi sekaligus, mis. tracker yang sempat offline. */
    public function batch(Request $request): JsonResponse
    {
        $car = $this->gps->carFromToken($this->token($request));
        if (! $car) {
            return response()->json(['message' => 'Token GPS tidak valid.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'locations' => ['required', 'array', 'min:1', 'max:100'],
            'locations.*.latitude' => ['required', 'numeric', 'between:-90,90'],
            'locations.*.longitude' => ['required', 'numeric', 'between:-180,180'],
            'locations.*.speed' => ['nullable', 'numeric', 'between:0,300'],
            'locations.*.heading' => ['nullable', 'numeric', 'between:0,360'],
            'locations.*.accuracy' => ['nullable', 'numeric', 'min:0'],
            'locations.*.source' => ['nullable', 'in:gps_tracker,driver_phone'],
            'locations.*.recorded_at' => ['nullable', 'date', 'before_or_equal:+5 minutes'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data posisi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $tersimpan = 0;
        foreach ($validator->validated()['locations'] as $data) {
            $this->gps->record($car, $data, $data['source'] ?? VehicleLocation::SOURCE_GPS_TRACKER);
            $tersimpan++;
        }

        return response()->json(['message' => 'Posisi tersimpan.', 'saved' => $tersimpan], 201);
    }

    private function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'speed' => ['nullable', 'numeric', 'between:0,300'],
            'heading' => ['nullable', 'numeric', 'between:0,360'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'source' => ['nullable', 'in:gps_tracker,driver_phone'],
            'recorded_at' => ['nullable', 'date', 'before_or_equal:+5 minutes'],
        ];
    }

    private function token(Request $request): ?string
    {
        return $request->header('X-GPS-Token') ?: $request->bearerToken();
    }
}
