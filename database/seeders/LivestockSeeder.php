<?php

namespace Database\Seeders;

use App\Models\Livestock\Livestock;
use Illuminate\Database\Seeder;

class LivestockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Livestock::all()->count() === 0) {
            LiveStock::insert([
                [
                    Livestock::NAME => 'Cattle',
                    Livestock::PER_DAY_WATER_CONSUMPTION_IN_LITER => 30,
                    Livestock::IS_STANDARD_AE_TO_DSE_FACTOR => true,
                    Livestock::EMISSION_FACTOR => 63,
                ],
                [
                    Livestock::NAME => 'Sheep',
                    Livestock::PER_DAY_WATER_CONSUMPTION_IN_LITER => null,
                    Livestock::IS_STANDARD_AE_TO_DSE_FACTOR => false,
                    Livestock::EMISSION_FACTOR => 9,
                ],
                [
                    Livestock::NAME => 'Goat',
                    Livestock::PER_DAY_WATER_CONSUMPTION_IN_LITER => null,
                    Livestock::IS_STANDARD_AE_TO_DSE_FACTOR => false,
                    Livestock::EMISSION_FACTOR => 5,
                ],
            ]);
        }
    }
}
