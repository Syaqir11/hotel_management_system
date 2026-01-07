<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room_type extends Model
{
    /** @use HasFactory<\Database\Factories\RoomTypeFactory> */
    use HasFactory;

    protected $fillable = ['name','price_per_night','max_occupancy','description','star'];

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
