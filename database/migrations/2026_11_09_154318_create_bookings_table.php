<?php

use App\Enums\Enums\BookingStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreign('customer_id')->on('id')->references('users')->cascadeOnDelete()->nullable(false);
            $table->foreignId('service_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->nullable(false);
            $table->smallInteger('day')->nullable(false);
            $table->string('start_time', 4)->nullable(false);
            $table->string('end_time', 4)->nullable(false);
            $table->string('status')->nullable(false)->default(BookingStatusEnum::Pending->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
