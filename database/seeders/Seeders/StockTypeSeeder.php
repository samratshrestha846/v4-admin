<?php

namespace Database\Seeders\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\StockType;

/**
 * @StockTypeSeeder
 */
class StockTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stockTypes = [
            ['name' => StockTypes::PROVISIONED, 'slug' => Str::slug(StockTypes::PROVISIONED)],
            ['name' => StockTypes::PRODUCTION, 'slug' => Str::slug(StockTypes::PRODUCTION)],
            ['name' => StockTypes::TESTING, 'slug' => Str::slug(StockTypes::TESTING)],
            ['name' => StockTypes::READY, 'slug' => Str::slug(StockTypes::READY)],
            ['name' => StockTypes::FACTORY_OUTGOING, 'slug' => Str::slug(StockTypes::FACTORY_OUTGOING)],
            ['name' => StockTypes::INSTALLED, 'slug' => Str::slug(StockTypes::INSTALLED)],
            ['name' => StockTypes::FACTORY_INCOMING, 'slug' => Str::slug(StockTypes::FACTORY_INCOMING)],
            ['name' => StockTypes::REPAIR, 'slug' => Str::slug(StockTypes::REPAIR)],
            ['name' => StockTypes::RETIRED, 'slug' => Str::slug(StockTypes::RETIRED)],
            ['name' => StockTypes::INSTALLATION_AWAITING, 'slug' => Str::slug(StockTypes::INSTALLATION_AWAITING)],
        ];

        foreach ($stockTypes as $stockType) {
            StockType::firstOrCreate(['slug' => $stockType['slug']],
                array_merge($stockType, ['status' => StockTypes::STOCK_TYPE_ACTIVE])
            );
        }
    }
}
