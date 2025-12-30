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
        Schema::table(DBTables::UDOSE_RECORD_SETTINGS, function (Blueprint $table) {
            $table->integer('supplement_density')->nullable()->after('supplement_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::UDOSE_RECORD_SETTINGS, function (Blueprint $table) {
            $table->dropColumn('supplement_density');
        });
    }
};
