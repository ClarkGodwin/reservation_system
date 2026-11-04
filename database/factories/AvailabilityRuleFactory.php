<?php

namespace Database\Factories;

use App\Models\AvailabilityRule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvailabilityRule>
 */
class AvailabilityRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vendor_id' => User::inRandomOrder('id')->first()->id,

            'weekdays' => $this->faker->randomElement([
                '1-5',
                '1-7',
                '1-3, 5-6',
                '1-2, 4, 6-7',
            ]),

            'start_time' => $this->faker->randomElement([
                '07:00',
                '07:30',
                '08:00',
                '09:00',
            ]),

            'end_time' => $this->faker->randomElement([
                '09:30',
                '10:00',
                '10:30',
                '11:00',
            ])
        ];
    }
}
