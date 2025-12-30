<?php

namespace Database\Seeders\Seeders;

use App\Models\Supplement;
use Illuminate\Database\Seeder;

/**
 * @SupplementSeeder
 */
class SupplementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplements = config('static-data.supplements_gram_per_ml');

        foreach ($supplements as $supplement) {

            Supplement::query()->updateOrCreate([
                'id' => $supplement['id'],
                'external_device_id' => $supplement['external_device_id'],
            ],
                [
                    'name' => $supplement['name'],
                    'slug' => $supplement['slug'],
                    'nutrition' => $supplement['nutrition'],
                    'density' => $supplement['density'],
                    'is_active' => $supplement['is_active'],
                    'methane_reducing_factor' => $supplement['methane_reducing_factor'],
                    'standard_concentration' => $supplement['standard_concentration'],
                ]);
        }
    }
}
