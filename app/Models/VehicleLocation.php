<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleLocation extends Model
{
    use HasFactory;

    public const SOURCE_GPS_TRACKER = 'gps_tracker';

    public const SOURCE_DRIVER_PHONE = 'driver_phone';

    public const SOURCE_SIMULATION = 'simulation';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'speed' => 'float',
        'heading' => 'float',
        'accuracy' => 'float',
        'recorded_at' => 'datetime',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function isOnline(): bool
    {
        $menit = (int) config('rental.gps.online_minutes', 5);

        return $this->recorded_at !== null
            && $this->recorded_at->gte(now()->subMinutes($menit));
    }
}
