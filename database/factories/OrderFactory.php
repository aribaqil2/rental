<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $pickup = now()->addDays(fake()->numberBetween(1, 14))->setTime(9, 0);
        $duration = fake()->numberBetween(1, 5);
        $price = 350000;

        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'booking_code' => 'RNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'customer_address' => fake()->address(),
            'pickup_at' => $pickup,
            'return_at' => $pickup->copy()->addDays($duration),
            'duration_days' => $duration,
            'price_per_day' => $price,
            'subtotal' => $duration * $price,
            'deposit' => 500000,
            'total' => $duration * $price + 500000,
            'status' => Order::STATUS_PENDING,
        ];
    }
}
