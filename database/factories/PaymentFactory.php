<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount'=>fake()->numberBetween(100,500),
            'payment_method'=>fake()->randomElement(['QR','CC','Debit']),
            'payment_status'=>fake()->randomElement(['pending','successful','failed']),
            'booking_id' => Booking::inRandomOrder()->first()->id,
        ];
    }
}
