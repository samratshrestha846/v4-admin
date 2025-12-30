<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUdoseRecordSettingsTableAddForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('udose_record_settings', function (Blueprint $table) {
            $table->renameColumn('supplement_id', 'old_supplement_id');
        });

        Schema::table('udose_record_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('supplement_id')->nullable()->after('site_id');
            $table->foreign('supplement_id')->references('id')->on('supplements');
        });

        $udoseSettings = DB::table('udose_record_settings')->get();
        foreach ($udoseSettings as $setting) {
            DB::table('udose_record_settings')->where('id', $setting->id)
                ->update(['supplement_id' => $setting->old_supplement_id]);
        }
        Schema::table('udose_record_settings', function (Blueprint $table) {
            $table->dropColumn('old_supplement_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {}
}
