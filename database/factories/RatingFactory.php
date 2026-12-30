<?php

namespace Database\Factories;

use App\Enums\UserRoleEnum;
use App\Models\Rating;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => User::query()
                ->where('role', UserRoleEnum::Client->value)
                ->inRandomOrder()
                ->firstOrFail()
                ->id,

            'service_id' => Service::inRandomOrder()->firstOrFail()->id,
            'note' => $this->faker->numberBetween(1, 5),
        ];
    }
}
