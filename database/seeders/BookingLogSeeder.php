<?php

namespace Database\Seeders;

use App\Models\BookingLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BookingLog::factory()->count(30)->create();
    }
}
