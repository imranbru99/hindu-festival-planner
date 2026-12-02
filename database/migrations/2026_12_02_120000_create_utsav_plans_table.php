<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utsav_plans', function (Blueprint $table) {
            $table->id();
            $table->string('festival_name');
            $table->date('falls_on')->nullable();
            $table->string('tithi_name');
            $table->string('temple_name');
            $table->string('food_plan');
            $table->boolean('public')->default(false);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utsav_plans');
    }
};
