<?php

namespace Database\Factories;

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
        return [
            'room_types_id'=>Room_type::inRandomOrder()->first()->id,
            'status'=>fake()->randomElement(['available','occupied']),
            'is_featured'=>fake()->boolean(),
        ];
    }
}
