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
        Schema::table(DBTables::DEVICE_CONFIGURATIONS, function (Blueprint $table) {
            $table->json('variants')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::DEVICE_CONFIGURATIONS, function (Blueprint $table) {
            $table->dropColumn('variants');
        });
    }
};
