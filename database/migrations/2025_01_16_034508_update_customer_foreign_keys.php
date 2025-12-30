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
        Schema::table(DBTables::SALES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_id_foreign', DBTables::SALES));
        });

        Schema::table(DBTables::UDOSE_AGS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_id_foreign', DBTables::UDOSE_AGS));
        });

        Schema::table(DBTables::PADDOCKS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_id_foreign', DBTables::PADDOCKS));
        });

        Schema::table(DBTables::LAB_REPORTS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_id_foreign', DBTables::LAB_REPORTS));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::SALES, function (Blueprint $table) {
            $table->foreign('customer_id')->on(DBTables::CUSTOMERS)->references('id');
        });

        Schema::table(DBTables::UDOSE_AGS, function (Blueprint $table) {
            $table->foreign('customer_id')->on(DBTables::CUSTOMERS)->references('id');
        });

        Schema::table(DBTables::PADDOCKS, function (Blueprint $table) {
            $table->foreign('customer_id')->on(DBTables::CUSTOMERS)->references('id');
        });

        Schema::table(DBTables::LAB_REPORTS, function (Blueprint $table) {
            $table->foreign('customer_id')->on(DBTables::CUSTOMERS)->references('id');
        });
    }
};
