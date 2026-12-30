<?php

namespace App\Policies;

use App\Enums\BookingStatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Review $review): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Service $service): bool
    {
        return $user->role == UserRoleEnum::Client->value
            && $user->bookings()
                ->where('service_id', $service->id)
                ->where('status', BookingStatusEnum::Completed->value)
                ->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Review $review): bool
    {
        return $review->author_id == $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Review $review): bool
    {
        return $review->author_id == $user->id || $user->role == UserRoleEnum::Admin->value;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Review $review): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Review $review): bool
    {
        return false;
    }
}
