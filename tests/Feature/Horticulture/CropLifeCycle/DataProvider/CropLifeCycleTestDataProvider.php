<?php

namespace Tests\Feature\Horticulture\CropLifeCycle\DataProvider;

use CropLifeCycleColumnConstant;

trait CropLifeCycleTestDataProvider
{
    public function getInvalidData(): array
    {
        return [
            'crop_stage_name.required' => [
                'data' => ['crop_stage_name' => ''],
                'column' => 'crop_stage_name'],

            'crop_stage_name.string' => [
                'data' => ['crop_stage_name' => 1234.98797],
                'column' => 'crop_stage_name'],

            'started_in_days.required' => [
                'data' => ['started_in_days' => ''],
                'column' => 'ended_in_days'],

            'started_in_days.string' => [
                'data' => ['started_in_days' => '90 days'],
                'column' => 'ended_in_days'],

            'ended_in_days.required' => [
                'data' => ['ended_in_days' => ''],
                'column' => 'started_in_days'],

            'ended_in_days.string' => [
                'data' => ['ended_in_days' => '90 days'],
                'column' => 'ended_in_days'],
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

    public function getValidData(): array
    {
        return [
            [
                [
                    CropLifeCycleColumnConstant::CROP_STAGE_NAME => 'Crop Stage Name',
                    CropLifeCycleColumnConstant::STARTED_IN_DAYS => 90,
                    CropLifeCycleColumnConstant::ENDED_IN_DAYS => 90,
                ],
            ],
        ];
    }

    public function getDetailPayloadStructure(): array
    {
        return [
            'id',
            CropLifeCycleColumnConstant::CROP_STAGE_NAME,
            CropLifeCycleColumnConstant::STARTED_IN_DAYS,
            CropLifeCycleColumnConstant::ENDED_IN_DAYS,
        ];
    }
}
