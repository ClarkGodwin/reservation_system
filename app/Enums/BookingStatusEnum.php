<?php

namespace App\Enums\Enums;

enum BookingStatusEnum : string //any modification here has to match the enum declaration in booking.ts bookingStatusEnum export
{
    case Pending = 'pending';
    case Expired = 'expired';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
}
