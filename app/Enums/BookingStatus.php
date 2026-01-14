<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label()
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PAID => 'Paid',
            self::ONGOING => 'Ongoing',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color()
    {
        return match ($this) {
            self::PENDING => 'bg-yellow-600 text-zinc-300',
            self::PAID => 'bg-yellow-950 text-zinc-300',
            self::ONGOING => 'bg-green-900 text-zinc-300',
            self::COMPLETED => 'bg-blue-900 text-zinc-300',
            self::CANCELLED => 'bg-red-900 text-zinc-300',
        };
    }
}
