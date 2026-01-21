<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia; // for spatie Media
use Spatie\MediaLibrary\InteractsWithMedia;  // for spatie Media
use Spatie\MediaLibrary\MediaCollections\Models\Media; // Don't forget this for conversions!
use App\Enums\RoomStatus;

class Room extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\RoomsFactory> */
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'room_types_id',
        'price_per_night',
        'max_occupancy',
        'status',
    ];

    protected $with = ['media'];


    protected $casts = [
        'status' => RoomStatus::class,
    ];

    protected $appends = ['status_label', 'status_color'];

    public function room_type()
    {
        return $this->belongsTo(Room_type::class, 'room_types_id', 'id');
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getStatusLabelAttribute()
    {
        return $this->status->label();
    }

    public function getStatusColorAttribute()
    {
        return $this->status->color();
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('room_images')
             ->useDisk('public'); // or s3 if you want later
    }
}
