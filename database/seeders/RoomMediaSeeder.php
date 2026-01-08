<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Room;
use App\Models\Room_type;

class RoomMediaSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = Room_type::all();

        foreach ($roomTypes as $roomType) {

            if (!$roomType) {
                continue;
            }

            $type = strtolower($roomType->name);
            $path = public_path("room_type_images/{$type}");

            if (!File::exists($path)) {
                logger("Folder not found: {$path}");
                continue;
            }

            $images = File::files($path);

            if (count($images) === 0) {
                logger("No images in: {$path}");
                continue;
            }

            $roomType->addMedia(
                $images[array_rand($images)]->getPathname()
            )->toMediaCollection('image');
        }
    }
}
