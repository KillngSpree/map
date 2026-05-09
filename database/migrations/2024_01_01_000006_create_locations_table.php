<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->cascadeOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained('trips')->nullOnDelete();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->float('speed')->default(0);           // km/h
            $table->float('heading')->default(0);          // degrees (0-360)
            $table->float('accuracy')->default(0);         // meters
            $table->float('altitude')->nullable();         // meters
            $table->float('distance_from_prev')->default(0); // meters
            $table->timestamp('recorded_at');
            $table->timestamps();

            // Spatial index for geo-queries
            $table->index(['driver_id', 'recorded_at']);
            $table->index(['trip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
