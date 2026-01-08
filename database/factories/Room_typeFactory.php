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
        return [
            'name'=>$name,
            'description'=>fake()->paragraph(),
            'star'=>fake()->numberBetween(1,5),
            
        ];
    }
}
