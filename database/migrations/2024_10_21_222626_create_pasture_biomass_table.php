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
        Schema::create(DBTables::PASTURE_BIOMASS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id')->nullable();
            $table->string('latitude', 100)->nullable();
            $table->string('longitude', 100)->nullable();
            $table->date('date')->nullable();
            $table->decimal('area_ha', 10, 2)->nullable();
            $table->integer('food_on_offer_kg')->nullable();
            $table->integer('groundcover_percent')->nullable();
            $table->integer('mean_drytsdm_kgha')->nullable();
            $table->integer('mean_greentsdm_kgha')->nullable();
            $table->integer('mean_kgha')->nullable();
            $table->integer('rate_per_day_kgha')->nullable();
            $table->integer('seasonal_comparision_rank')->nullable();
            $table->integer('std_kgha')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::PASTURE_BIOMASS);
    }
};
