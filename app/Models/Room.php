<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia; // for spatie Media
use Spatie\MediaLibrary\InteractsWithMedia;  // for spatie Media
use Spatie\MediaLibrary\MediaCollections\Models\Media; // Don't forget this for conversions!

class Room extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\RoomsFactory> */
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = ['room_types_id','status'];
    protected $with = ['media'];

    public function room_type()
    {
        return $this->belongsTo(Room_type::class, 'room_types_id', 'id');
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
