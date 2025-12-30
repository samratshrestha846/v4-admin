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
        Schema::table(DBTables::SITE_LOCATIONS, function (Blueprint $table) {
            $table->json('performer')->nullable()->after('msg_original_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::SITE_LOCATIONS, function (Blueprint $table) {
            $table->dropColumn('performer');
        });
    }
};
