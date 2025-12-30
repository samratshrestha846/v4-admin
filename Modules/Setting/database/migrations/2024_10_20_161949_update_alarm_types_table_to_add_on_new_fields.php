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
        Schema::table(DBTables::ALARM_TYPES, function (Blueprint $table) {
            $table->boolean('visible_to_customers')->default(false)->change();
            $table->mediumText('actual_cause')->nullable()->after('description');
            $table->mediumText('possible_cause')->nullable()->after('actual_cause');
            $table->boolean('can_auto_restart')->default(false)->after('status');
            $table->unsignedSmallInteger('ignorable_weight')->nullable()->after('can_auto_restart');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::ALARM_TYPES, function (Blueprint $table) {
            $table->dropColumn('actual_cause', 'possible_cause', 'can_auto_restart', 'ignorable_weight');
        });
    }
};
