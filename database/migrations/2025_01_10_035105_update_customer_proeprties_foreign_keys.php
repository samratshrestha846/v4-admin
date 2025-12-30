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
        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::LAB_SAMPLES));
        });

        Schema::table(DBTables::LAB_REPORTS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::LAB_REPORTS));
        });

        Schema::table(DBTables::SITES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::SITES));
        });

        Schema::table('customer_optiweigh_records', function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', 'customer_optiweigh_records'));
        });

        Schema::table('optiweigh_kpis', function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', 'optiweigh_kpis'));
        });

        Schema::table(DBTables::CERES_TAG_PFI_DAILY_SUMMARIES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CERES_TAG_PFI_DAILY_SUMMARIES));
        });

        Schema::table(DBTables::CERESTAG_DETAILS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CERESTAG_DETAILS));
        });

        Schema::table(DBTables::CERESTAG_ALERTS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CERESTAG_ALERTS));
        });

        Schema::table(DBTables::CERESTAG_OBSERVATIONS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CERESTAG_OBSERVATIONS));
        });

        Schema::table(DBTables::PADDOCKS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::PADDOCKS));
        });

        Schema::table(DBTables::SUB_BLOCKS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::SUB_BLOCKS));
        });

        Schema::table(DBTables::UDOSE_AG_SESSION_SUMMARY, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));
        });

        Schema::table(DBTables::CUSTOMER_PROPERTY_SETTINGS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CUSTOMER_PROPERTY_SETTINGS));
        });

        Schema::table(DBTables::CUSTOMER_SUBSCRIPTIONS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::CUSTOMER_SUBSCRIPTIONS));
        });

        // UDose detail
        // UDose Feeed analysis

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::LAB_REPORTS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::SITES, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table('customer_optiweigh_records', function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table('optiweigh_kpis', function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CERES_TAG_PFI_DAILY_SUMMARIES, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CERESTAG_DETAILS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CERESTAG_ALERTS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CERESTAG_OBSERVATIONS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::PADDOCKS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::SUB_BLOCKS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::UDOSE_AG_SESSION_SUMMARY, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CUSTOMER_PROPERTY_SETTINGS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });

        Schema::table(DBTables::CUSTOMER_SUBSCRIPTIONS, function (Blueprint $table) {
            $table->foreign('customer_property_id')->on(DBTables::CUSTOMER_PROPERTIES)->references('id');
        });
    }
};
