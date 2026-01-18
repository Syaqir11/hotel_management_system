<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('now', '+1month');
        $night = fake()->numberBetween(1, 7);
        return [
            'check_in_date' => $checkIn,
            'check_out_date' => (clone $checkIn)->modify("+{$night} days"),
            'occupancy' => fake()->numberBetween(1, 14),
            'user_id' => User::inRandomOrder()->first()->id,
            'room_id' => Room::inRandomOrder()->first()->id,
        ];
    }
}
