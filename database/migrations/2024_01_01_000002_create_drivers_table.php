<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('employee_id')->unique()->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('license_number')->nullable();
            $table->date('license_expiry')->nullable();
            $table->string('vehicle_plate', 20)->nullable();
            $table->string('vehicle_type')->default('sedan'); // sedan, van, truck, motorcycle
            $table->string('vehicle_color')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->enum('status', ['online', 'offline', 'moving'])->default('offline');
            $table->decimal('current_latitude', 10, 8)->nullable();
            $table->decimal('current_longitude', 11, 8)->nullable();
            $table->float('current_speed')->default(0); // km/h
            $table->float('current_heading')->default(0); // degrees
            $table->timestamp('last_seen_at')->nullable();
            $table->boolean('sos_active')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
