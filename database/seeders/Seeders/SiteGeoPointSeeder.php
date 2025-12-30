<?php

namespace Database\Seeders\Seeders;

// use App\Models\Role;

use App\Models\Concerns\DefaultValue\MapLayer\MapLayerSeedData;
use App\Models\Map\MapLayer;
use Illuminate\Database\Seeder;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\SiteGeoPoint;

/**
 * @UserSeeder
 */
class SiteGeoPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapLayerName = array_column(MapLayerSeedData::LAYERS, 'name');
        $mapLayerData = MapLayer::all();

        $geoLocationData = config('static-data.geo_locations.points');

        foreach ($geoLocationData as $mapLayerDatum) {
            SiteGeoPoint::updateOrCreate(['name' => $mapLayerDatum['name'], 'geom' => $mapLayerDatum], [
                'name' => $mapLayerDatum['name'],
                'geom' => $mapLayerDatum['geom'],
                'customer_property_id' => CustomerProperty::first()?->id,
                'map_layer_id' => $mapLayerData->where('name', $mapLayerDatum['layer_name'])->first()?->id,
            ]);
        }
    }
}
