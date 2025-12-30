<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceConfiguration;
use Random\RandomException;

/**
 * @DeviceFaker
 */
class DeviceFaker extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws RandomException
     */
    public function run(): void
    {
        $deviceConfigurations = DeviceConfiguration::all();
        foreach ($deviceConfigurations as $deviceConfiguration) {
            Device::withoutEvents(function () use ($deviceConfiguration) {
                Device::factory(random_int(5, 10))->create([
                    'device_configuration_id' => $deviceConfiguration->id,
                ]);
            });
        }
    }
}
