<?php

namespace App\Enums;

enum RoomStatus: string
{
    case OCCUPIED = 'occupied';
    case AVAILABLE = 'available';

    public function label()
    {
        return match ($this) {
            self::OCCUPIED => 'Occupied',
            self::AVAILABLE => 'Available',
        };
    }

    public function color()
    {
        return match ($this) {
            self::OCCUPIED => 'bg-gradient-to-r from-red-500 to-pink-600',
            self::AVAILABLE => 'bg-gradient-to-r from-emerald-500 to-green-600',
        };
    }
}
