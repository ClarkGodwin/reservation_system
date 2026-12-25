<?php

use App\Enums\BookingStatusEnum;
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
            $table->foreignId('customer_id')->references('id')->on('users')->cascadeOnDelete()->nullable(false);
            $table->foreignId('service_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->nullable(false);
            $table->smallInteger('day')->nullable(false);
            $table->dateTime('start_time')->nullable(false);
            $table->dateTime('end_time')->nullable(false);
            $table->string('status')->nullable(false)->default(BookingStatusEnum::Pending->value);
            $table->dateTime('expired_at');
            $table->timestamp('confirmation_email_sent_at');
            $table->timestamp('reminder_email_sent_at');
            $table->timestamp('cancelled_at');
            $table->foreignId('cancelled_by')->references('id')->on('users')->cascadeOnDelete();
            $table->string('cancellation_reason');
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
