<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Amenity;
use App\Models\Room_type;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AmenityRoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Room types (FAIL FAST if missing)
        $single = Room_type::where('name', 'Single')->firstOrFail();
        $double = Room_type::where('name', 'Double')->firstOrFail();
        $deluxe = Room_type::where('name', 'Deluxe')->firstOrFail();
        $suite  = Room_type::where('name', 'Suite')->firstOrFail();

        // Amenities
        $wifi    = Amenity::where('name', 'Wi-fi')->firstOrFail();
        $ac      = Amenity::where('name', 'Air Conditioner')->firstOrFail();
        $parking = Amenity::where('name', 'Parking')->firstOrFail();
        $pool    = Amenity::where('name', 'Pool')->firstOrFail();
        $tv      = Amenity::where('name', 'TV')->firstOrFail();

        // Attach amenities
        $single->amenities()->sync([
            $wifi->id,
            $ac->id,
            $parking->id,
            $pool->id,
        ]);

        $double->amenities()->sync([
            $wifi->id,
            $ac->id,
            $parking->id,
            $pool->id,
        ]);

        $deluxe->amenities()->sync([
            $wifi->id,
            $ac->id,
            $parking->id,
            $pool->id,
            $tv->id,
        ]);

        $suite->amenities()->sync([
            $wifi->id,
            $ac->id,
            $parking->id,
            $pool->id,
            $tv->id,
        ]);
    }
}