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
        Schema::table(DBTables::CARBON_CREDIT_CLAIMS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_claimed_by_id_foreign', DBTables::CARBON_CREDIT_CLAIMS));
        });
        Schema::table(DBTables::REFERRERS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::REFERRERS));
        });

        Schema::table(DBTables::SERVICE_LOGS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::SERVICE_LOGS));
        });

        Schema::table('notification_settings', function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', 'notification_settings'));
        });

        Schema::table('logs', function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', 'logs'));
        });

        Schema::table(DBTables::SITE_ACTIVITIES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::SITE_ACTIVITIES));
        });

        Schema::table(DBTables::UDOSE_AG_SITE_ACTIVITIES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::UDOSE_AG_SITE_ACTIVITIES));
        });

        Schema::table(DBTables::UDOSE_STOP_REASONS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::UDOSE_STOP_REASONS));
        });

        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_sample_taken_by_foreign', DBTables::LAB_SAMPLES));
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CARBON_CREDIT_CLAIMS, function (Blueprint $table) {
            $table->foreign('claimed_by_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::REFERRERS, function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::SERVICE_LOGS, function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::SERVICE_LOGS)->references('id');
        });

        Schema::table('notification_settings', function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table('logs', function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::SITE_ACTIVITIES, function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::UDOSE_AG_SITE_ACTIVITIES, function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::UDOSE_STOP_REASONS, function (Blueprint $table) {
            $table->foreign('user_id')->on(DBTables::USERS)->references('id');
        });

        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            $table->foreign('sample_taken_by')->on(DBTables::USERS)->references('id');
        });
    }
};
