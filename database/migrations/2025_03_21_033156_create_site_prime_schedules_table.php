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
        Schema::create('site_prime_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->time('schedule_time');

            $table->timestamps();
            $table->foreign('site_id')->references('id')->on(\App\Constants\DBTables::SITES);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_prime_settings');
    }
};
