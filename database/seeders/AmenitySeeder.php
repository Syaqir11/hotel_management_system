<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Amenity::insert([
            ['name' => 'Wi-fi','icon' => 'mdi-wifi'],
            ['name' => 'Pool','icon' => 'mdi-pool'],
            ['name' => 'Air Conditioner','icon' => 'mdi-air-conditioner'],
            ['name' => 'Parking','icon' => 'mdi-parking'],
            ['name' => 'Service','icon' => 'mdi-room-service'],
            ['name' => 'TV','icon' => 'mdi-tv'],
        ]);
    }
}
