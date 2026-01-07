<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomsFactory> */
    use HasFactory;

    protected $fillable = ['room_types_id','status'];

    public function room_type(){
        return $this->belongsTo(Room_type::class,'room_types_id','id');
    }
    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
