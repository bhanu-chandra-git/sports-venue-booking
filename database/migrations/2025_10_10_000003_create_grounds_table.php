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
        Schema::create('grounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('surface_type'); // Grass, Turf, Clay, etc.
            $table->decimal('length', 8, 2)->nullable(); // in meters
            $table->decimal('width', 8, 2)->nullable(); // in meters
            $table->decimal('hourly_rate', 10, 2);
            $table->json('available_sports'); // Array of sport IDs
            $table->json('facilities')->nullable(); // Lighting, Scoreboard, etc.
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grounds');
    }
};
