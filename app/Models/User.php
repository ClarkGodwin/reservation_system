<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's User exported type in auth.ts file
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property float $note
 * @property string $avatar
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'role', 'avatar', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Only the user with the vendor role can create services
     * This function creates the relationship between the user model and the service model
     *
     * To link to the services that were created by a vendor(user model)
     *
     * @return HasMany<Service, User>
     */
    public function services() : HasMany {
        return $this->hasMany(Service::class, 'vendor_id');
    }

    /**
     * To link to the availabilityRules of a vendor(user model)
     *
     * @return HasMany<AvailabilityRule, User>
     */
    public function availabilityRules() : HasMany {
        return $this->hasMany(AvailabilityRule::class, 'vendor_id');
    }

    /**
     * Only the user with the client role can book services, either the vendor or the client can cancell it
     * This function creates the relationship between the user model and the booking model
     *
     * to link  to  the booked services by a client(user model)
     *
     * @return HasMany<Booking, User>
     */
    public function bookings() : HasMany {
        return $this->hasMany(Booking::class, 'client_id');
    }

    /**
     * to link to eventual reservations that have been cancled by the user
     * @return HasMany<Booking, User>
     */
    public function bookingsCancelled() : HasMany {
        return $this->hasMany(Booking::class, 'canceled_by');
    }

    /**
     * I think the name of the function speaks for itself
     * @return HasMany<BookingLog, User>
     */
    public function bookingLogsThatTheUserIsTheAuthorOf() : HasMany {
        return $this->hasMany(BookingLog::class, 'actor_id');
    }

    /**
     * This is the function describing the relationship between the Review and the User model
     *
     * check the .dbml file for more details about this table
     *
     * @return HasMany<Review, User>
     */
    public function reviews() : HasMany {
        return $this->hasMany(Review::class, 'author_id');
    }

    /**
     * This is the function describing the relationship between the Rating and the User model
     *
     * check the .dbml file for more details about this table
     *
     * @return HasMany<Rating, User>
     */
    public function ratings() : HasMany {
        return $this->hasMany(Rating::class, 'author_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
