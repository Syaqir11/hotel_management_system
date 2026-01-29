<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Room_type;

class RoomMediaSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::with('room_type')->get();
        
        // Define image URLs for each room type - fixed URLs and added more variety
        $typeImages = [
            'standard' => [
                'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&fit=crop',
                'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&fit=crop',
                'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&fit=crop',
                'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564501049418-3c27787d01e8?w=800&fit=crop',
            ],
            'double' => [
                'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564078516393-cf04bd966897?w=800&fit=crop',
                'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564501049418-3c27787d01e8?w=800&fit=crop',
                'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&fit=crop',
            ],
            'deluxe' => [
                'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564078516393-cf04bd966897?w=800&fit=crop',
                'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&fit=crop',
                'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&fit=crop',
                'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&fit=crop',
            ],
            'suite' => [
                'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564078516393-cf04bd966897?w=800&fit=crop',
                'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&fit=crop',
                'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&fit=crop',
                'https://images.unsplash.com/photo-1564501049418-3c27787d01e8?w=800&fit=crop',
            ],
        ];

        foreach ($rooms as $room) {
            if (!$room || !$room->room_type) {
                logger("Room {$room->id} has no room type assigned");
                continue;
            }

            $typeName = strtolower($room->room_type->name);
            
            // Clean the type name to match array keys
            $typeKey = str_replace(' ', '_', $typeName);
            
            // If type not found in array, use default
            if (!isset($typeImages[$typeKey])) {
                logger("Room type '{$typeKey}' not found in image list, using 'standard'");
                $typeKey = 'standard';
            }

            // Pick a random image for this room type
            $imageUrl = $typeImages[$typeKey][array_rand($typeImages[$typeKey])];

            try {
                // Add media from URL with better error handling
                $room->addMediaFromUrl($imageUrl)
                    ->toMediaCollection('image');
                    
                echo "✅ Attached image to Room {$room->room_number} ({$room->room_type->name})\n";
                
                // Add a small delay to avoid rate limiting
                usleep(200000); // 0.2 second delay
                
            } catch (\Exception $e) {
                logger("❌ Failed to attach image to Room {$room->id}: " . $e->getMessage());
                // Try with a fallback URL
                $this->useFallbackImage($room);
            }
        }
        
        echo "\n🎉 Room media seeding completed!\n";
    }
    
    /**
     * Fallback method if primary URLs fail
     */
    private function useFallbackImage($room): void
    {
        $fallbackUrls = [
            'https://images.unsplash.com/photo-1564501049418-3c27787d01e8?w=800&fit=crop', // Generic hotel room
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&fit=crop', // Modern room
            'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&fit=crop', // Luxury room
        ];
        
        try {
            $fallbackUrl = $fallbackUrls[array_rand($fallbackUrls)];
            $room->addMediaFromUrl($fallbackUrl)
                ->toMediaCollection('image');
            echo "⚠️ Used fallback image for Room {$room->room_number}\n";
        } catch (\Exception $e) {
            logger("Failed to attach fallback image to Room {$room->id}: " . $e->getMessage());
        }
    }
}