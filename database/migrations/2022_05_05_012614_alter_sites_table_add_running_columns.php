<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->boolean('is_alarmed')->default(false)->after('credit_type');
            $table->boolean('is_running')->default(true)->after('is_alarmed');
            $table->timestamp('communicated_at')->nullable()->after('is_running');
        });

        $sites = DB::table('sites')->get();

        foreach ($sites as $site) {
            $status = DB::table('udose_record_hours')->where('site_id', $site->id)->orderByDesc('id')
                ->first();

            $attributes = [];
            if (! is_null($status)) {
                $lastCommunicated = DB::table('udose_records')->where('id', $status->udose_record_id)->first();
                $attributes['communicated_at'] = $lastCommunicated?->msg_original_date;
                if ($status->status_code === 2) {
                    $attributes['is_alarmed'] = true;
                    $attributes['is_running'] = false;
                } elseif ($status->status_code === 0 || $status->status_code === 1) {
                    $attributes['is_alarmed'] = false;
                    $attributes['is_running'] = $status->status_code;
                } else {
                    $attributes['is_alarmed'] = false;
                    $attributes['is_running'] = false;
                }
                DB::table('sites')->where('id', $site->id)->update($attributes);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['is_alarmed', 'is_running', 'communicated_at']);
        });
    }
};
