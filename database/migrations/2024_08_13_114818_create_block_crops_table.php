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
        Schema::create(DBTables::BLOCK_CROPS, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('crop_id');
            $table->date('date_from');
            $table->date('date_to');
            $table->morphs('cropable');

            $table->foreign('crop_id')->on(DBTables::CROPS)->references('id')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::BLOCK_CROPS);
    }
};
