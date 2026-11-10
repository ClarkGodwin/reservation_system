<?php

namespace App\Models;

use App\Enums\Enums\BookingStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's Booking exported type in booking.ts file
 *
 * @property int $id
 * @property int $customer_id
 * @property int $service_id
 * @property int $day
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property string $status
 * @property Carbon|null $expired_at
 * @property Carbon|null $reminder_email_sent_at
 * @property Carbon|null $confirmation_email_sent_at
 * @property Carbon|null $canceled_at
 * @property int|null $cancelled_by
 * @property string|null $cancelled_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => BookingStatusEnum::class,
        ];
    }
}
