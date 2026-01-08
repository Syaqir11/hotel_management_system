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
        $rooms = Room::all();

        foreach ($rooms as $room) {

            if (!$room) {
                continue;
            }

            $type = strtolower($room->room_type->name);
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

            $room->addMedia(
                $images[array_rand($images)]->getPathname()
            )->toMediaCollection('image');
        }
    }
}
