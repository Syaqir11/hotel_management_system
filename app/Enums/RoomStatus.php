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
            self::OCCUPIED => 'bg-yellow-600 text-zinc-300',
            self::AVAILABLE => 'bg-green-800 text-zinc-300',
        };
    }
}
