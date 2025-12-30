<?php

namespace Tests\Feature\Horticulture\Crop\DataProvider;

use App\Models\HortiCulture\Crop;
use CropColumnConstant;
use Faker\Generator;
use Illuminate\Support\Str;

trait CropTestDataProvider
{
    public function insertCropData(): array
    {
        /** @var Generator $faker */
        $faker = $this->faker;
        $cropData = [];
        for ($i = 0; $i < 15; $i++) {
            $cropData[] = [
                CropColumnConstant::NAME => $faker->name,
                CropColumnConstant::LIFE_SPAN_IN_DAYS => $faker->numberBetween(1, 365),
            ];
        }
        Crop::query()->upsert($cropData, [CropColumnConstant::NAME]);

        return $cropData;
    }

    public function getInvalidData(): array
    {
        return [
            'name.required' => ['data' => ['name' => ''], 'column' => CropColumnConstant::NAME],
            'name.max' => ['data' => ['name' => Str::random(101)], 'column' => CropColumnConstant::NAME],
            'name.string' => ['data' => ['name' => 123], 'column' => CropColumnConstant::NAME],
            'life_span_in_days.required' => ['data' => ['life_span_in_days' => ''], 'column' => CropColumnConstant::LIFE_SPAN_IN_DAYS],
            'life_span_in_days.integer' => ['data' => ['life_span_in_days' => 'abc'], 'column' => CropColumnConstant::LIFE_SPAN_IN_DAYS],
        ];
    }

    public function getValidData(): array
    {
        return
            [
                [
                    [
                        CropColumnConstant::NAME => 'Potato',
                        CropColumnConstant::LIFE_SPAN_IN_DAYS => 30,
                    ],
                ],
            ];
    }

    public function getValidDataWithJsonStructure(): array
    {
        return [
            [
                'data' => $this->getValidData()[0][0],
                'payloadStructure' => $this->getNonListPayloadStructure($this->getDetailPayloadStructure())[0][0],
            ],
        ];
    }

    public function getDetailPayloadStructure(): array
    {
        return [
            'id',
            CropColumnConstant::NAME,
            CropColumnConstant::LIFE_SPAN_IN_DAYS,
        ];
    }
}
