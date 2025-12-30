<?php

namespace Database\Seeders\Seeders;

// use App\Models\Role;

use App\Models\Concerns\DefaultValue\MapLayer\MapLayerSeedData;
use App\Models\Map\MapLayer;
use Illuminate\Database\Seeder;

/**
 * @UserSeeder
 */
class MapLayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapLayerData = MapLayerSeedData::LAYERS;
        foreach ($mapLayerData as $mapLayerDatum) {
            MapLayer::updateOrCreate(['name' => $mapLayerDatum['name']], $mapLayerDatum);
        }
    }
}
