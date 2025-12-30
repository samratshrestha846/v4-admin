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
        Schema::table('udose_record_four_hours', function (Blueprint $table) {
            $table->integer('tank_level_percent')->after('nutrient_tank_level')->nullable();
        });

        $sites = DB::table('sites')->get();
        foreach ($sites as $site) {
            $setting = DB::table('udose_record_settings')->select('id', 'site_id', 'nutrient_tank_capacity')
                ->where('site_id', $site->id)->orderByDesc('id')->first();
            $fourHourly = DB::table('udose_record_four_hours')->select('id', 'site_id', 'nutrient_tank_level')
                ->where('site_id', $site->id)->get();
            foreach ($fourHourly as $row) {
                $nutrientTankPercent = 0;
                if ($row->nutrient_tank_level !== 0) {
                    try {
                        $nutrientTankPercent = round(($row->nutrient_tank_level / $setting->nutrient_tank_capacity)
                                                     * 100);
                    } catch (Exception $exception) {
                        $nutrientTankPercent = 0;
                    }
                }
                DB::table('udose_record_four_hours')->where('id', $row->id)
                    ->update(['tank_level_percent' => $nutrientTankPercent]);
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
        Schema::table('udose_record_four_hours', function (Blueprint $table) {
            $table->dropColumn('tank_level_percent');
        });
    }
};
