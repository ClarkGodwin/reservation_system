<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Enums\BookingStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's Booking exported type in booking.ts file
 *
 * @property int $id
 * @property int $booking_id
 * @property int $actor_id
 * @property string $from_status
 * @property string $to_status
 * @property string $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */


class BookingLog extends Model
{
    /** @use HasFactory<\Database\Factories\BookingLogFactory> */
    use HasFactory;

    /**
     * to link to the Booking class element the BookingLog class element belongs to
     * @return BelongsTo<Booking, BookingLog>
     */
    public function booking() : BelongsTo {
        return $this->belongsTo(Booking::class);
    }

    /**
     * to link to the user responsible from the modification of the Booking class element with the id , booking_id
     *
     * @return BelongsTo<User, BookingLog>
     */
    public function actor() : BelongsTo {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => BookingStatusEnum::class,
            'to_status' => BookingStatusEnum::class,
        ];
    }
}
