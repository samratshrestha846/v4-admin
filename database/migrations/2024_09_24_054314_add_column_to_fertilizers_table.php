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
        Schema::table(DBTables::FERTILIZERS, function (Blueprint $table) {
            $table->decimal('water_mass')->comment('in gm')->after('is_active');
            $table->decimal('fertilizer_mass')->comment('in gm')->after('water_mass');
            $table->decimal('solution_volume')->comment('in ml')->after('fertilizer_mass');
            $table->decimal('solution_weight')->comment('in gm')->after('solution_volume');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::FERTILIZERS, function (Blueprint $table) {
            $table->dropColumn(['water_mass', 'fertilizer_mass', 'solution_volume', 'solution_weight']);
        });
    }
};
