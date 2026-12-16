<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Enums\BookingStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 * @property string|null $cancellation_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    /**
     * Only the user with the client role can book services, either the vendor or the client can cancell it
     * This function creates the relationship between the user model and the booking model
     *
     * To link the booking model to the user model
     *
     * @return BelongsTo<User, Booking>
     */
    public function customer() : BelongsTo {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * to link to the user who canceled the reservation if it's not the system
     * @return BelongsTo<User, Booking>
     */
    public function cancled_by() : BelongsTo {
        return $this->belongsTo(User::class, 'canceled_by');
    }

    /**
     * to link the booked service
     * @return BelongsTo<Service, Booking>
     */
    public function service() : BelongsTo {
        return $this->belongsTo(Service::class);
    }

    /**
     * to link to all the BookingLog class elements the Booking class element has
     * @return HasMany<BookingLog, Booking>
     */
    public function bookingLogs() : HasMany {
        return $this->hasMany(BookingLog::class);
    }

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
