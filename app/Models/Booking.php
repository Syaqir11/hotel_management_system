<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\BookingStatus;

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'guest_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'occupancy',
        'status',
        'payment_status',  // Add this
    ];

    protected $casts = [
        'status' => BookingStatus::class,
    ];

    protected $appends = ['status_label', 'status_color'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusLabelAttribute()
    {
        return $this->status->label();
    }

    public function getStatusColorAttribute()
    {
        return $this->status->color();
    }
}
