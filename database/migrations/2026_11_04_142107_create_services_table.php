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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->on('id')->references('users')->cascadeOnUpdate()->cascadeOnDelete()->nullable(false);
            $table->string('name')->nullable(false);
            $table->text('description')->nullable(false);
            $table->tinyInteger('session_duration_minutes')->nullable(false);
            $table->smallInteger('price_per_session')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
