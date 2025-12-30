<?php

namespace Tests\Feature\Horticulture\UDoseAg\DataProvider;

use App\Constants\Status;
use UDoseAgColumnConstant;

trait UDoseAgTestDataProvider
{
    public function getInvalidData(): array
    {
        return [
            'empty values to payload' => [
                'data' => [
                    UDoseAgColumnConstant::DEVICE_ID => '',
                    UDoseAgColumnConstant::NAME => '',
                    UDoseAgColumnConstant::SERIAL_NUMBER => '',
                    UDoseAgColumnConstant::STATUS => '',
                    UDoseAgColumnConstant::TRAILER_NO => '',
                    UDoseAgColumnConstant::IS_ALARMED => '',
                    UDoseAgColumnConstant::IS_RUNNING => '',
                    UDoseAgColumnConstant::COMMUNICATED_AT => '',
                    UDoseAgColumnConstant::CUSTOMER_ID => '',
                ],
                'error_keys' => [
                    UDoseAgColumnConstant::DEVICE_ID,
                    UDoseAgColumnConstant::NAME,
                    UDoseAgColumnConstant::TRAILER_NO,
                    UDoseAgColumnConstant::CUSTOMER_ID,
                ],
                'number_of_expected_errors' => 4,
            ],
            'Non existing and invalid data provided' => [
                'data' => [
                    UDoseAgColumnConstant::DEVICE_ID => 1,
                    UDoseAgColumnConstant::NAME => 'UDose Ag Name',
                    UDoseAgColumnConstant::SERIAL_NUMBER => '',
                    UDoseAgColumnConstant::STATUS => 5,
                    UDoseAgColumnConstant::TRAILER_NO => '989079978978979',
                    UDoseAgColumnConstant::IS_ALARMED => '',
                    UDoseAgColumnConstant::IS_RUNNING => '',
                    UDoseAgColumnConstant::COMMUNICATED_AT => '',
                    UDoseAgColumnConstant::CUSTOMER_ID => 13000,
                ],
                'error_keys' => [
                    UDoseAgColumnConstant::DEVICE_ID,
                    UDoseAgColumnConstant::STATUS,
                    UDoseAgColumnConstant::CUSTOMER_ID,
                ],
                'number_of_expected_errors' => 3,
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

    public function getValidData(): array
    {
        return
            [
                [
                    [
                        UDoseAgColumnConstant::DEVICE_ID => null,
                        UDoseAgColumnConstant::NAME => 'UDose Ag Name',
                        UDoseAgColumnConstant::SERIAL_NUMBER => '0986709',
                        UDoseAgColumnConstant::STATUS => Status::ACTIVE,
                        UDoseAgColumnConstant::TRAILER_NO => '989079978978979',
                        UDoseAgColumnConstant::IS_ALARMED => false,
                        UDoseAgColumnConstant::IS_RUNNING => true,
                        UDoseAgColumnConstant::CUSTOMER_ID => 1,
                        UDoseAgColumnConstant::COMMUNICATED_AT => null,
                        UDoseAgColumnConstant::INSTALLED_AT => '2024-05-01 05:09:00',
                    ],
                ],
            ];
    }

    public function getDetailPayloadStructure(): array
    {
        return
            ['id',
                UDoseAgColumnConstant::DEVICE_ID,
                UDoseAgColumnConstant::NAME,
                UDoseAgColumnConstant::SERIAL_NUMBER,
                UDoseAgColumnConstant::STATUS,
                UDoseAgColumnConstant::TRAILER_NO,
                UDoseAgColumnConstant::IS_ALARMED,
                UDoseAgColumnConstant::IS_RUNNING,
                UDoseAgColumnConstant::CUSTOMER_ID,
                UDoseAgColumnConstant::COMMUNICATED_AT,
                UDoseAgColumnConstant::INSTALLED_AT,
            ];
    }
}
