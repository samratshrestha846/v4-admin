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
        Schema::table(DBTables::CUSTOMER_PROPERTIES, function (Blueprint $table) {
            $table->tinyInteger('is_active')->default(0)->after('cerestag_identifier');
            $table->string('reason')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CUSTOMER_PROPERTIES, function (Blueprint $table) {
            $table->dropColumn(['is_active', 'reason']);
        });
    }
};
