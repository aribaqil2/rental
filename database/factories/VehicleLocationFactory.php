<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\VehicleLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VehicleLocation> */
class VehicleLocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'latitude' => -7.718 + fake()->randomFloat(4, -0.02, 0.02),
            'longitude' => 109.015 + fake()->randomFloat(4, -0.02, 0.02),
            'speed' => fake()->numberBetween(0, 50),
            'heading' => fake()->numberBetween(0, 359),
            'accuracy' => fake()->numberBetween(5, 30),
            'source' => VehicleLocation::SOURCE_GPS_TRACKER,
            'recorded_at' => now(),
        ];
    }
}
