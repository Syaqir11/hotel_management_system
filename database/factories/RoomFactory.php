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

        return [
            'room_types_id' => $roomType->id,
            'status'       => fake()->randomElement(['available','occupied']),
            'is_featured'  => fake()->boolean(),

        ];
    }
}
