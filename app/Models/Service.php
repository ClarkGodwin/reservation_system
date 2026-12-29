<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's Service exported type in service.ts file
 *
 * @property int $id
 * @property int $vendor_id
 * @property string $name
 * @property string $description
 * @property int $session_duration_minutes
 * @property int $price_per_session
 * @property boolean $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['vendor_id', 'name', 'description', 'session_duration_minutes', 'price_per_session'])]
class Service extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceFactory> */
    use HasFactory;

    /**
     * Only the user with the vendor role can create services
     * This function creates the relationship between the user model and the service model
     *
     * To link to the user who created the service
     *
     * @return BelongsTo<User, Service>
     */
    public function creator() : BelongsTo {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    /**
     * to link to all the bookings that were made for a specific service
     * @return HasMany<Booking, Service>
     */
    public function bookings() : HasMany {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
