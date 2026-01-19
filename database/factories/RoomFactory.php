<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Room_type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get a random room type
        $roomType = Room_type::inRandomOrder()->first();

        // Determine max_occupancy based on room type name
        $maxOccupancy = match ($roomType->name) {
            'Single' => fake()->numberBetween(1, 2),
            'Double' => fake()->numberBetween(2, 4),
            'Suite' => fake()->numberBetween(6, 10),
            'Deluxe' => fake()->numberBetween(8, 14),
            default => fake()->numberBetween(1, 4), // Fallback
        };

        return [
            'room_types_id' => $roomType->id,
            'status' => fake()->randomElement(['available', 'occupied']),
            'price_per_night' => fake()->numberBetween(80, 500),
            'max_occupancy' => $maxOccupancy,
            'is_featured' => fake()->boolean(),
        ];
    }
}
