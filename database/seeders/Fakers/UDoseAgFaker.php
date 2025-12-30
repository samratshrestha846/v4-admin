<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Modules\Customer\Models\Customer;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\StockType;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;
use Modules\Horticulture\Models\UDoseAg;

/**
 * @DeviceFaker
 */
class UDoseAgFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stockTypeIds = StockType::whereIn('name', [StockTypes::READY, StockTypes::FACTORY_OUTGOING])
            ->get()
            ->pluck('id')
            ->toArray();
        $stockTypeProduction = StockType::where('name', StockTypes::PRODUCTION)->first();

        $devices = Device::whereIn(DeviceColumnConstant::STOCK_TYPE_ID, $stockTypeIds)->get();

        if (! count($devices)) {
            Artisan::call('db:seed', ['--class' => DeviceFaker::class]);
            $devices = Device::whereIn(DeviceColumnConstant::STOCK_TYPE_ID, $stockTypeIds)->get();
        }
        $customerPropertyIds = Customer::select('id')->get()->pluck('id')->toArray();
        if (! $customerPropertyIds) {
            Artisan::call('db:seed', ['--class' => CustomerFaker::class]);
            $customerPropertyIds = Customer::select('id')->get()->pluck('id')->toArray();
        }
        foreach ($devices as $device) {
            UDoseAg::factory(1)->create([
                UDoseAgColumnConstant::DEVICE_ID => $device->id,
                UDoseAgColumnConstant::CUSTOMER_ID => $customerPropertyIds[array_rand($customerPropertyIds)],
            ]);
            Device::withoutEvents(function () use ($device, $stockTypeProduction) {
                $device->stock_type_id = $stockTypeProduction?->id;
                $device->save();
            });
        }
    }
}
