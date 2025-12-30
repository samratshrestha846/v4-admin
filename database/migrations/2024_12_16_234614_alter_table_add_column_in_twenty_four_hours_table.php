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
        Schema::table(DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS, function (Blueprint $table) {
            $table->unsignedInteger('guessed_nutrient_flow')->nullable()->after('nutrient_flow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS, function (Blueprint $table) {
            $table->dropColumn('guessed_nutrient_flow');
        });
    }
};
