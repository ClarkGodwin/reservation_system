<?php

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
        Schema::create('availability_rules', function (Blueprint $table) {
            $table->id();
            $table->foreign('vendor_id')->on('id')->references('users')->cascadeOnUpdate()->cascadeOnDelete()->nullable(false);
            $table->string('weekdays', 15)->nullable(false);
            $table->string('start_time', 5)->nullable(false);
            $table->string('end_time', 5)->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availability_rules');
    }
};
