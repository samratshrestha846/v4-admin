<?php

namespace Database\Seeders;

use App\Constants\Environment;
use Database\Seeders\Fakers\CarbonCreditFaker;
use Database\Seeders\Fakers\CustomerFaker;
use Database\Seeders\Fakers\DeviceFaker;
use Database\Seeders\Fakers\DeviceStockFaker;
use Database\Seeders\Fakers\LabSampleFaker;
use Database\Seeders\Fakers\NotificationSettingFaker;
use Database\Seeders\Fakers\NutridoseFaker;
use Database\Seeders\Fakers\OptiweighKpisFaker;
use Database\Seeders\Fakers\PaddockFaker;
use Database\Seeders\Fakers\SiteFaker;
use Database\Seeders\Fakers\SkywaveMessageFaker;
use Database\Seeders\Fakers\TransportEmissionFaker;
use Database\Seeders\Fakers\TransportEmissionTrackerFaker;
use Database\Seeders\Fakers\UDoseAgFaker;
use Database\Seeders\Fakers\UdoseAgTelemetryDataFaker;
use Database\Seeders\Fakers\UdoseRecordSettingsFaker;
use Database\Seeders\Fakers\UsersFaker;
use Database\Seeders\Seeders\ConfigurationSetSeeders;
use Database\Seeders\Seeders\DeviceConfigurationSeeder;
use Database\Seeders\Seeders\LabSampleTypeSeeder;
use Database\Seeders\Seeders\LabSeeder;
use Database\Seeders\Seeders\LabTestParamSeeder;
use Database\Seeders\Seeders\RegionSeeder;
use Database\Seeders\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\Seeders\SiteGeoLineSeeder;
use Database\Seeders\Seeders\SiteGeoPointSeeder;
use Database\Seeders\Seeders\SiteGeoPolygonSeeder;
use Database\Seeders\Seeders\StockTypeSeeder;
use Illuminate\Database\Seeder;
use Modules\Customer\Database\Seeders\CreditAccountFaker;
use Modules\Setting\Database\Seeders\AlarmTypeSeeder;

/**
 * @DatabaseSeeder
 */
class DatabaseSeeder extends Seeder
{
    /** @var list<class-string<Seeder>> */
    protected array $fakers = [
        CustomerFaker::class,
        UsersFaker::class,
        DeviceFaker::class,
        DeviceStockFaker::class,
        SiteFaker::class,
        SkywaveMessageFaker::class,
        UdoseRecordSettingsFaker::class,
        NutridoseFaker::class,
        NotificationSettingFaker::class,
        LabSampleFaker::class,
        CarbonCreditFaker::class,
        TransportEmissionFaker::class,
        TransportEmissionTrackerFaker::class,
        OptiweighKpisFaker::class,
        SiteGeoPolygonSeeder::class,
        SiteGeoLineSeeder::class,
        SiteGeoPointSeeder::class,
        UDoseAgFaker::class,
        PaddockFaker::class,
        CreditAccountFaker::class,
        UdoseAgTelemetryDataFaker::class,
    ];

    /** @var list<class-string<Seeder>> */
    protected array $fakersForDevelopment = [
        //        UDoseAgFaker::class,
        UdoseAgTelemetryDataFaker::class,
    ];

    /** @var list<class-string<Seeder>> */
    protected array $seeders = [
        RolesAndPermissionsSeeder::class,
        StockTypeSeeder::class,
        DeviceConfigurationSeeder::class,
        //        SupplementSeeder::class,
        RegionSeeder::class,
        LabSampleTypeSeeder::class,
        LabTestParamSeeder::class,
        ConfigurationSetSeeders::class,
        LabSeeder::class,
        //        MapLayerSeeder::class,
        LivestockSeeder::class,
        AlarmTypeSeeder::class,
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call($this->seeders);

        if (app()->environment([Environment::PRODUCTION, Environment::UAT])) {
            return;
        }

        if (app()->environment(Environment::DEVELOPMENT)) {
            $this->call($this->fakersForDevelopment);

            return;
        }

        $confirmation = $this->command->confirm(
            'Do you wish to run fakers? Fakers create dummy data for test purpose.'
        );

        if ($confirmation) {
            $this->call($this->fakers);
        }
    }
}
