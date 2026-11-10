<?php

namespace Database\Factories;

use App\Enums\Enums\BookingStatusEnum;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::inRandomOrder('id')->first()->id,

            'service_id' => Service::inRandomOrder('id')->first()->id,

            'day' => $this->faker->numberBetween(1, 7),

            'start_time' => $this->faker
                ->dateTimeBetween('now', '+1 hour')
                ->format('Y-m-d H:i:s'),

            'end_time' => $this->faker
                ->dateTimeBetween('+2 hour', '+3 hour')
                ->format('Y-m-d H:i:s'),

            'status' => $this->faker->randomElement(BookingStatusEnum::cases())->value,

            'expired_at' => $this->faker
                ->dateTimeBetween('+2 hour', '+3 hour')
                ->format('Y-m-d H:i:s'),
        ];
    }
}
