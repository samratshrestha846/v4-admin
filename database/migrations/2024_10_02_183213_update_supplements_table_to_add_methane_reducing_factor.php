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
        Schema::table(DBTables::SUPPLEMENTS, function (Blueprint $table) {
            $table->float('methane_reducing_factor')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::SUPPLEMENTS, function (Blueprint $table) {
            $table->dropColumn('methane_reducing_factor');
        });
    }
};
