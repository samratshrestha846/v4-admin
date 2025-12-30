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
        Schema::table(DBTables::CROP_LIFE_CYCLES, function (Blueprint $table) {
            if (Schema::hasColumn(DBTables::CROP_LIFE_CYCLES, 'nutrients')) {
                $table->dropColumn('nutrients');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CROP_LIFE_CYCLES, function (Blueprint $table) {
            $table->json('nutrients')->nullable();
        });
    }
};
