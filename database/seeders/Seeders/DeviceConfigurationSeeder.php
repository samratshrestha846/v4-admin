<?php

namespace Database\Seeders\Seeders;

use Illuminate\Database\Seeder;
use Modules\Device\Constants\DeviceVariantConstant;
use Modules\Device\Models\DeviceConfiguration;

class DeviceConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deviceConfigurations = [
            [
                'name' => 'uDOSE',
                'type' => 'uDOSE',
                'status' => 1,
                'variants' => DeviceVariantConstant::UDOSE_VARIANTS,
            ],
            [
                'name' => 'ucam',
                'type' => 'ucam',
                'status' => 0,
                'variants' => DeviceVariantConstant::UCAM_VARIANTS,
            ],
            [
                'name' => 'Nutridose',
                'type' => 'nutridose',
                'status' => 0,
                'variants' => DeviceVariantConstant::NUTRIDOSE_VARIANTS,
            ],
            [
                'name' => 'uDose Mini',
                'type' => 'udose mini',
                'status' => 0,
                'variants' => [],
            ],
            [
                'name' => 'uBOT',
                'type' => 'uBOT',
                'status' => 1,
                'variants' => DeviceVariantConstant::UBOT_VARIANTS,
            ],
            [
                'name' => 'uDOSE AG',
                'type' => 'uDOSE AG',
                'status' => 1,
                'variants' => DeviceVariantConstant::UDOSE_AG_VARIANTS,
            ],
        ];

        foreach ($deviceConfigurations as $deviceConfiguration) {
            $configuration = DeviceConfiguration::updateOrCreate(
                ['name' => $deviceConfiguration['name']],
                $deviceConfiguration
            );

            if ($configuration instanceof DeviceConfiguration) {
                $configuration->tags = config('static-data.device_configuration_tags.'.$configuration->type);
                $configuration->save();
            }
        }
    }
}
