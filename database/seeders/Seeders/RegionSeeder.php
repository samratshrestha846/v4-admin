<?php

namespace Database\Seeders\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

/**
 * @RegionSeeder
 */
class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (config('static-data.regions') as $state => $regions) {
            foreach ($regions as $region) {
                Region::firstOrCreate(['name' => $region], ['state' => $state]);
            }
        }
    }
}
