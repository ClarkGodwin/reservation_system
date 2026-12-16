<?php

namespace Database\Factories;

use App\Enums\Enums\BookingStatusEnum;
use App\Models\Booking;
use App\Models\BookingLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingLog>
 */
class BookingLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fromStatus = $this->faker->randomElement(BookingStatusEnum::cases());

        /**
         * this variable contains the array of the remanining enum values except the one that $fromstatus contains
         * this is to be sure that fromStatus never has the same value as toStatus
         */
        $toStatuses = array_values(array_filter(
            BookingStatusEnum::cases(),
            fn ($status) => $status !== $fromStatus
        ));

        $toStatus = $this->faker->randomElement($toStatuses);

        return [
            'booking_id' => Booking::inRandomOrder('id')->first()->id,
            'from_status' => $fromStatus->value,
            'to_status' => $toStatus->value,
            'actor_id' => User::inRandomOrder('id')->first()->id,
            'note' => $this->faker->sentence(),
        ];
    }
}
