<?php

namespace Database\Seeders\Seeders;

use App\Models\LabSampleType;
use App\Models\LabTestParam;
use Illuminate\Database\Seeder;

/**
 * @LabTestTypeParamSeeder
 */
class LabTestParamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $labTestTypeParams = config('static-data.lab_test_parameters');

        $labSampleTypes = LabSampleType::get();

        foreach ($labSampleTypes as $labSampleType) {
            $params = $labTestTypeParams[$labSampleType->name] ?? [];
            if (empty($params)) {
                continue;
            }

            foreach ($params as $param) {
                LabTestParam::updateOrCreate(
                    [
                        'lab_sample_type_id' => $labSampleType->id,
                        'test_type' => $param['test_type'],
                    ], [
                        'lab_sample_type_id' => $labSampleType->id,
                        'test_type' => $param['test_type'],
                        'params' => ($param['params']),
                    ]);
            }
        }
    }
}
