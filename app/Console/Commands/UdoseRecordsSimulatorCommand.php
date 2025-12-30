<?php

namespace App\Console\Commands;

use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Site\Models\SiteHealth;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @UdoseRecordsSimulatorCommand
 */
class UdoseRecordsSimulatorCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:urc {--site_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates udose records for testing purposes';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (config('app.env') !== 'local') {
            $this->error('This command is only available in local environment');

            return 0;
        }

        $siteId = $this->option('site_id');
        if (! $siteId) {
            $siteId = Site::first()->id;
        }
        if (! $siteId) {
            $this->error('No sites found, Please run seeder first');

            return 1;
        }
        $this->simulateData($siteId);

        return true;
    }

    public function simulateData(int $siteId): void
    {
        $startDate = Carbon::now()->subMonth()->startOfDay();
        $this->info(sprintf('Generating data for site %s, starting from date: %s', $siteId, $startDate));
        $endDate = Carbon::now();
        $totalHours = $startDate->diffInHours($endDate);
        $tankLevel = 1000;
        $isForthHour = 0;
        $totalNutrientFlow = 0;
        $totalWaterFlow = 0;

        $this->createSettingsIfNotExist($siteId);

        // generate hourly data, calculate water flow, nutrient flow, and tank level
        for ($noOfHours = 0; $noOfHours < $totalHours; $noOfHours++) {
            $messageDate = $startDate->addHour();
            if ($startDate->isBetween('10:00:00', '19:00:00')) {
                $waterFlow = 0;
                $nutrientFlow = 0;
                $batteryVoltage = rand(12, 14);
                $solarVoltage = 0;
            } else {
                $waterFlow = rand(0, 1000);
                $minNF = (int) $waterFlow * 0.5;
                $nutrientFlow = rand($minNF, 1200);
                $solarVoltage = rand(10, 16);
                $batteryVoltage = rand(12, 14);
            }
            if ($tankLevel === 0) {
                $nutrientFlow = 0;
            }

            UdoseRecordHour::create([
                'site_id' => $siteId,
                'message_date' => $messageDate,
                'water_flow' => $waterFlow,
                'nutrient_flow' => $nutrientFlow,
                'status_code' => 1,
            ]);
            SiteHealth::create([
                'site_id' => $siteId,
                'message_date' => $messageDate,
                'battery_voltage' => $batteryVoltage,
                'solar_voltage' => $solarVoltage,
            ]);

            $tankLevel = (int) $tankLevel - ($nutrientFlow / 1000);
            $totalNutrientFlow += $nutrientFlow;
            $totalWaterFlow += $waterFlow;
            // Four Hourly
            $isForthHour++;
            if ($isForthHour === 4) {
                $isForthHour = 0;
                // build four hour packets:
                $tankLevelPercent = (int) (($tankLevel / 1000) * 100);
                $highestConductivity = rand(400, 2000);
                $lowestConductivity = rand(0, 500);
                UdoseRecordFourHour::create([
                    'site_id' => $siteId,
                    'message_date' => $messageDate,
                    'tank_level_percent' => $tankLevelPercent,
                    'nutrient_tank_level' => $tankLevel,
                    'highest_conductivity' => $highestConductivity,
                    'lowest_conductivity' => $lowestConductivity,
                ]);
            }

            // TwentyFour Hourly
            if ($messageDate->hour === 23) {
                // save 24 hour packets
                UdoseRecordTwentyFourHour::create([
                    'site_id' => $siteId,
                    'message_date' => $messageDate,
                    'nutrient_flow' => $totalNutrientFlow,
                    'water_flow' => $totalWaterFlow,
                    'dose_count' => rand(10, 20),
                    'pump_runtime' => rand(150, 300),
                    'rainfall' => rand(0, 20),
                ]);
                $totalWaterFlow = 0;
                $totalNutrientFlow = 0;
            }
        }
        $this->info('Completed!!');
    }

    public function createSettingsIfNotExist(int $siteId): void
    {
        $settings = UdoseRecordSetting::where('site_id', $siteId)->latest()->first();
        if (is_null($settings)) {
            UdoseRecordSetting::create([
                'site_id' => $siteId,
                'message_date' => Carbon::now(),
                'supplement_id' => 1,
                'trigger_point' => 60,
                'target_dose' => 40,
                'nutrient_tank_capacity' => 1000,
                'nutrient_tank_current_level' => 1000,
                'nutrient_flow' => 0,
                'livestock_count' => 500,
                'conductivity_probe_mode' => 1,
                'conductivity_skip_level' => 7000,
                'conductivity_alarm_level' => 15000,
                'conductivity_skip_limit' => 10,
            ]);
        }
    }
}
