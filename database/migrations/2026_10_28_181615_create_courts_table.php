<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surface')->nullable();
            $table->decimal('hourly_rate', 10, 2)->default(0);

            // Court operating hours
            $table->time('opening_time')->default('09:00:00');
            $table->time('closing_time')->default('22:00:00');

            $table->enum('status', [
                'active',
                'maintenance',
                'inactive',
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};