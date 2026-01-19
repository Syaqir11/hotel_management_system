<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case PAID = 'confirmed';
    case CHECKEDIN = 'checked_in';
    case CHECKEDOUT = 'checked_out';
    case CANCELLED = 'cancelled';

    public function label()
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PAID => 'Confirmed',
            self::CHECKEDIN => 'Checked-in',
            self::CHECKEDOUT => 'Checked-out',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color()
    {
        return match ($this) {
            self::PENDING => 'bg-yellow-600 text-zinc-300',
            self::PAID => 'bg-yellow-950 text-zinc-300',
            self::CHECKEDIN => 'bg-green-900 text-zinc-300',
            self::CHECKEDOUT => 'bg-blue-900 text-zinc-300',
            self::CANCELLED => 'bg-red-900 text-zinc-300',
        };
    }
}
