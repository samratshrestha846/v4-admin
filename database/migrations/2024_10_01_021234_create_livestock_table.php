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
        Schema::create(DBTables::LIVESTOCKS, function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->float('emission_factor');
            $table->float('per_day_per_head_water_consumption_in_liter')->nullable();
            $table->float('AE_to_DSE_factor')->nullable();
            $table->boolean('is_standard_ae_dse_factor')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::LIVESTOCKS);
    }
};
