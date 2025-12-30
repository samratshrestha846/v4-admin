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
        Schema::create('sent_orbcomm_command_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->string('telemetry', 100);
            $table->string('action', 50);
            $table->string('value', 50);
            $table->string('raw_payload');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sent_orbcomm_command_logs');
    }
};
