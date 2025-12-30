<?php

use App\Constants\DBTables;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(DBTables::CROP_LIFE_CYCLES, function (Blueprint $table) {
            $table->unsignedBigInteger('crop_id')->nullable();
            $table->foreign('crop_id')->references('id')->on(DBTables::CROPS)->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CROP_LIFE_CYCLES, function (Blueprint $table) {
            $table->dropForeign(['crop_id']);
            $table->dropColumn('crop_id');
        });
    }
};
