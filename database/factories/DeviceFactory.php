<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Device\Models\Device;

/**
 * @DeviceFactory
 */
class DeviceFactory extends Factory
{
    protected $model = Device::class;

    public function definition(): array
    {
        return [
            'gateway_modem_number' => Str::random(8),
            'serial_number' => Str::random(10),
        ];
    }
}
