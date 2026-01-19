<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone_number',
    ];


    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
