<?php

namespace Database\Seeders\Fakers;

use Carbon\Carbon;
use Database\Factories\SiteFactory;
use Illuminate\Database\Seeder;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;

/**
 * @SiteFaker
 */
class SiteFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // For devices whose stock types are already installed
        $devices = Device::whereHas('stockType', function ($query) {
            $query->whereHas('stock', function ($query) {
                $query->where('slug', StockTypes::INSTALLED);
            });
        })->get();

        foreach ($devices as $device) {
            SiteFactory::new()->count(1)->create([
                'device_id' => $device->id,
                'status' => 1,
            ]);
        }
        /******** END **********/

        /******** Devices whose stock types is ready to install   **********/
        $devices = Device::whereHas('stockType', function ($query) {
            $query->whereHas('stock', function ($query) {
                $query->whereIn('slug', StockTypes::STOCK_TYPES_TO_CREATE_SITE);
            });
        })->get();
        foreach ($devices as $device) {
            SiteFactory::new()->count(1)->create([
                'device_id' => $device->id,
                'status' => 1,
            ]);
            DeviceStock::create([
                'device_id' => $device->id,
                'stock_type_id' => StockType::where('slug', StockTypes::INSTALLED)->first()?->id,
                'user_id' => 1,
                'created_at' => Carbon::now(),
            ]);
        }
    }
}
