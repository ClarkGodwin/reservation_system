<?php

namespace Database\Seeders;

use App\Models\AvailabilityRule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AvailabilityRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AvailabilityRule::factory()->count(10)->create();
    }
}
