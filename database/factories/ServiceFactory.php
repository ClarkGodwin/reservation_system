<?php

namespace Database\Factories;

use App\Enums\UserRoleEnum;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vendor_id' => User::query()
                ->where('role', UserRoleEnum::Vendor->value)
                ->inRandomOrder()
                ->firstOrFail()
                ->id,
            'name' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(100),
            'session_duration_minutes' => $this->faker->randomElement([15, 30, 60, 90, 120]),
            'price_per_session' => $this->faker->numberBetween(1, 500),
            'is_active' => fake()->boolean(),
        ];
    }
}
