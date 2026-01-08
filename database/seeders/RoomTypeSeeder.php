<?php

namespace Database\Seeders;

use App\Models\Room_type;
use App\Models\Amenity;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\File;
class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Room_type::factory()->create(['name' => 'Single']);
        Room_type::factory()->create(['name' => 'Double']);
        Room_type::factory()->create(['name' => 'Deluxe']);
        Room_type::factory()->create(['name' => 'Suite']);
    }
}
