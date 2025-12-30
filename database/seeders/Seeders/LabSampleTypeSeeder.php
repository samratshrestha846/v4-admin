<?php

namespace Database\Seeders\Seeders;

use App\Models\LabSampleType;
use Illuminate\Database\Seeder;

/**
 * @LabSampleTypeSeeder
 */
class LabSampleTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $labTestTypes = config('static-data.lab_sample_types');

        foreach ($labTestTypes as $labTestType) {
            $labSample = LabSampleType::where('name', $labTestType['name'])->first();
            if (is_null($labSample)) {
                LabSampleType::create([
                    'name' => $labTestType['name'],
                    'test_types' => ! empty($labTestType['test_types']) ? ($labTestType['test_types']) : null,
                ]);
            }
        }
    }
}
