<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Amenity>
 */
class AmenityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->randomElement(['Wi-fi','Pool','Air-Conditioner','2 Parking','Service','TV']),
            'icon'=>function(array $attributes){
                return match ($attributes['name']){
                    'Wi-fi'=>'mdi-wifi',
                    'Pool'=>'mdi-pool',
                    'Air-Conditioner'=>'mdi-air-conditioner',
                    '2 Parking'=>'mdi-parking',
                    'Service'=>'mdi-room-service',
                    'TV'=>'mdi-tv',
                    default=>'mdi-error'
                };
            }
        ];
    }
}
