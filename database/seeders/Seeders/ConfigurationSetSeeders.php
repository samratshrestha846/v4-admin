<?php

namespace Database\Seeders\Seeders;

use App\Models\ConfigurationSet;
use Illuminate\Database\Seeder;

class ConfigurationSetSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configurationSets = config('static-data.configuration_sets');
        foreach ($configurationSets as $configurationSet) {
            ConfigurationSet::updateOrCreate(['key' => $configurationSet['key']],
                ['name' => $configurationSet['name'], 'options' => $configurationSet['options']]);
        }
    }
}
