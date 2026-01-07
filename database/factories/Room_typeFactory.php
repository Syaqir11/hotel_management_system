<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room_type>
 */
class Room_typeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Single', 'Double', 'Deluxe', 'Suite']);

        $occupancyMap = [
            'Single' => 2,
            'Double' => 4,
            'Deluxe' => 8,
            'Suite'  => 12,
        ];
        return [
            'name'=>$name,
            'price_per_night'=>fake()->numberBetween(80,500),
            'max_occupancy'=> $occupancyMap[$name],
            'description'=>fake()->paragraph(),
            'star'=>fake()->numberBetween(1,5),
            
        ];
    }
}
