<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Site\Models\UdoseRecordSetting;

class UdoseRecordSettingsFaker extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'site_id' => 1,
                'water_meter_ppl_or_lpp' => 1,
                'nutrient_meter_ppl' => 1,
                'dosing_mode' => 0,
                'nutrient_probe_mode' => 0,
                'conductivity_probe_mode' => 1,
                'telemetry_mode' => 1,
                'trigger_point' => 30,
                'target_dose' => 50,
                'dose_runtime' => 480,
                'max_pump_runtime' => 3000,
                'ml_while_pump_off_alarm' => 100,
                'nutrient_tank_capacity' => 1000,
                'nutrient_tank_height' => 1000,
                'nutrient_tank_current_level' => 590,
                'conductivity_skip_level' => 4000,
                'conductivity_alarm_level' => 6500,
                'conductivity_skip_limit' => 4,
                'supplement_id' => 1,
                'nutrient_concentration' => 60,
                'livestock_count' => 600,
                'telemetry_major_version' => 6,
                'board_firmware_year' => 21,
                'board_firmware_month' => 8,
                'board_firmware_day' => 4,
                'water_flow_unit' => 1,
                'water_flow_limit_per_hr' => 10,
                'recent_startup' => 0,
            ],
            [
                'site_id' => 2,
                'water_meter_ppl_or_lpp' => 1,
                'nutrient_meter_ppl' => 1,
                'dosing_mode' => 0,
                'nutrient_probe_mode' => 0,
                'conductivity_probe_mode' => 1,
                'telemetry_mode' => 1,
                'trigger_point' => 50,
                'target_dose' => 10,
                'dose_runtime' => 580,
                'max_pump_runtime' => 3500,
                'ml_while_pump_off_alarm' => 1000,
                'nutrient_tank_capacity' => 5000,
                'nutrient_tank_height' => 2000,
                'nutrient_tank_current_level' => 666,
                'conductivity_skip_level' => 5000,
                'conductivity_alarm_level' => 3000,
                'conductivity_skip_limit' => 10,
                'supplement_id' => 2,
                'nutrient_concentration' => 45,
                'livestock_count' => 1200,
                'telemetry_major_version' => 6,
                'board_firmware_year' => 21,
                'board_firmware_month' => 8,
                'board_firmware_day' => 4,
                'water_flow_unit' => 1,
                'water_flow_limit_per_hr' => 10,
                'recent_startup' => 0,
            ],
            [
                'site_id' => 3,
                'water_meter_ppl_or_lpp' => 1,
                'nutrient_meter_ppl' => 1,
                'dosing_mode' => 0,
                'nutrient_probe_mode' => 0,
                'conductivity_probe_mode' => 0,
                'telemetry_mode' => 1,
                'trigger_point' => 50,
                'target_dose' => 40,
                'dose_runtime' => 500,
                'max_pump_runtime' => 2000,
                'ml_while_pump_off_alarm' => 3000,
                'nutrient_tank_capacity' => 3000,
                'nutrient_tank_height' => 1000,
                'nutrient_tank_current_level' => 555,
                'conductivity_skip_level' => 4500,
                'conductivity_alarm_level' => 4000,
                'conductivity_skip_limit' => 8,
                'supplement_id' => 3,
                'nutrient_concentration' => 20,
                'livestock_count' => 4500,
                'telemetry_major_version' => 6,
                'board_firmware_year' => 21,
                'board_firmware_month' => 8,
                'board_firmware_day' => 4,
                'water_flow_unit' => 1,
                'water_flow_limit_per_hr' => 10,
                'recent_startup' => 0,
            ],
        ];

        foreach ($data as $arr) {
            UdoseRecordSetting::firstOrCreate(
                ['site_id' => $arr['site_id']],
                $arr
            );
        }
    }
}
