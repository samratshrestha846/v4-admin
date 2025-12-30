<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Auth\Models\User;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;

class DeviceStockFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $devices = Device::all();
        if ($devices->count() < 1) {
            $this->command->info('No devices found.');

            return;
        }
        $stockTypeId = StockType::select('id')->get();
        if ($stockTypeId->count() < 1) {
            $this->command->info('No stock types found, Please run the stock type seeder first');

            return;
        }
        $userId = User::select('id')->get();
        if ($userId->count() < 1) {
            $this->command->info('No users found.');

            return;
        }

        foreach ($devices as $device) {
            DeviceStock::create([
                'device_id' => $device->id,
                'stock_type_id' => $stockTypeId->random()->id,
                'user_id' => $userId->random()->id,
                'remarks' => null,
            ]);
        }
    }
}
