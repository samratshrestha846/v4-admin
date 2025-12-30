<?php

use App\Constants\DBTables;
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
        Schema::create(DBTables::CROP_LIFE_CYCLES, function (Blueprint $table) {
            $table->id();
            $table->string('crop_stage_name');
            $table->integer('started_in_days');
            $table->integer('ended_in_days');
            $table->json('nutrients');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::CROP_LIFE_CYCLES);
    }
};
