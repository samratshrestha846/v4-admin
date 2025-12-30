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
            $table->float('standard_concentration')->nullable()->after('methane_reducing_factor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::SUPPLEMENTS, function (Blueprint $table) {
            $table->dropColumn('standard_concentration');
        });
    }
};
