<?php

use App\Constants\DBTables;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS, function (Blueprint $table) {
            $table->unsignedBigInteger('site_supplement_id')->after('udose_record_setting_id')->nullable();
            $table->foreign('site_supplement_id')->references('id')->on(DBTables::SITE_SUPPLEMENTS)->cascadeOnDelete();
        });

        Schema::table(DBTables::UDOSE_RECORD_SETTINGS, function (Blueprint $table) {
            $table->unsignedBigInteger('site_supplement_id')->after('recent_startup')->nullable();
            $table->unsignedBigInteger('supplement_id')->nullable(true)->change();
            $table->foreign('site_supplement_id')->references('id')->on(DBTables::SITE_SUPPLEMENTS)->cascadeOnDelete();
        });

        Schema::table(DBTables::CARBON_CREDITS, function (Blueprint $table) {
            $table->unsignedBigInteger('site_supplement_id')->after('obtained_credit')->nullable();
            $table->foreign('site_supplement_id')->references('id')->on(DBTables::SITE_SUPPLEMENTS)->cascadeOnDelete();
        });

        Schema::table(DBTables::UDOSE_FEED_ANALYSIS, function (Blueprint $table) {
            $table->unsignedBigInteger('site_supplement_id')->after('livestock_count')->nullable();
            $table->foreign('site_supplement_id')->references('id')->on(DBTables::SITE_SUPPLEMENTS)->cascadeOnDelete();
        });

        /** Update udose_record_settings site supplement id from the udose record */
        DB::update(sprintf('UPDATE udose_record_settings urs SET site_supplement_id = 
                                    (SELECT id FROM site_supplements WHERE site_id = urs.site_id and 
                                        supplement_id = urs.supplement_id LIMIT 1)'));

        /** Update udose_record_twenty_four_hours site supplement id from the udose record */
        DB::update(sprintf('UPDATE udose_record_twenty_four_hours urtfh SET site_supplement_id = 
                                    (SELECT site_supplement_id FROM udose_record_settings WHERE udose_record_settings.id = urtfh.udose_record_setting_id LIMIT 1)'));

        /** Update udose_feed_analysis  supplement id from the udose record */
        DB::update(sprintf('UPDATE udose_feed_analysis ufa SET site_supplement_id = 
                                    (SELECT site_supplement_id FROM udose_record_settings WHERE udose_record_settings.id = ufa.udose_record_setting_id LIMIT 1)'));

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_site_supplement_id_foreign', DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS));
            $table->dropColumn('site_supplement_id');
        });

        Schema::table(DBTables::UDOSE_RECORD_SETTINGS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_site_supplement_id_foreign', DBTables::UDOSE_RECORD_SETTINGS));
            $table->unsignedBigInteger('supplement_id')->nullable(false)->change();
            $table->dropColumn('site_supplement_id');
        });

        Schema::table(DBTables::CARBON_CREDITS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_site_supplement_id_foreign', DBTables::CARBON_CREDITS));
            $table->dropColumn('site_supplement_id');
        });

        Schema::table(DBTables::UDOSE_FEED_ANALYSIS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_site_supplement_id_foreign', DBTables::UDOSE_FEED_ANALYSIS));
            $table->dropColumn('site_supplement_id');
        });
    }
};
