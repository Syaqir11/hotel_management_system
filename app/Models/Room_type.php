<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
class Room_type extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\RoomTypeFactory> */
    use HasFactory;
    use InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    } 

    protected $fillable = ['name','price_per_night','max_occupancy','description','star'];

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('image')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
            $this->addMediaConversion('thumb')
                ->width(368)
                ->height(232)
                ->performOnCollections('image'); 
    }

    public function room(){
        // rooms table uses 'room_types_id' as the foreign key
        return $this->hasMany(Room::class, 'room_types_id');
    }
    public function amenities(){
        // Explicitly specify pivot table and foreign keys to match migration
        return $this->belongsToMany(
            Amenity::class,
            'amenity_room_type',   // pivot table name in migration
            'room_types_id',       // foreign key on pivot pointing to room_types
            'amenity_id'           // foreign key on pivot pointing to amenities
        );
    }
    
}
