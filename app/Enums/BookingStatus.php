<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case BOOKED = 'booked';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::BOOKED => 'Booked',
            self::CANCELED => 'Canceled',
        };
    }
}