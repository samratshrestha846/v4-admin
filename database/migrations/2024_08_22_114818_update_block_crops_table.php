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
        Schema::table(DBTables::BLOCK_CROPS, function (Blueprint $table) {
            $table->unsignedBigInteger('number_of_plants')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::BLOCK_CROPS, function (Blueprint $table) {
            $table->dropColumn('number_of_plants');
        });
    }
};
