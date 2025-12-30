<?php

namespace Tests\Feature\Horticulture\Paddock\DataProvider;

use App\Models\Region;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Modules\Horticulture\Models\Paddock;

trait PaddockTestDataProvider
{
    public function getInvalidData(): array
    {
        return [
            'empty values to payload' => [
                'data' => [
                    PaddockColumnConstant::NAME => '',
                    PaddockColumnConstant::CUSTOMER_PROPERTY_ID => '',
                    PaddockColumnConstant::AREA_IN_HECTARE => '',
                ],
                'error_keys' => [
                    PaddockColumnConstant::NAME,
                    PaddockColumnConstant::CUSTOMER_PROPERTY_ID,
                ],
                'number_of_expected_errors' => 2,
            ],
            'Non existing and invalid data provided' => [
                'data' => [
                    PaddockColumnConstant::NAME => 'Paddock Name',
                    PaddockColumnConstant::CUSTOMER_PROPERTY_ID => 1,
                    PaddockColumnConstant::AREA_IN_HECTARE => 147181,
                ],
                'error_keys' => [
                    PaddockColumnConstant::CUSTOMER_PROPERTY_ID,
                ],
                'number_of_expected_errors' => 1,
            ],
        ];
    }

    public function getValidData(): array
    {
        return
            [
                [
                    [
                        PaddockColumnConstant::NAME => 'Paddock Name',
                        PaddockColumnConstant::AREA_IN_HECTARE => 2.5,
                        PaddockColumnConstant::CUSTOMER_PROPERTY_ID => '',
                    ],
                ],
            ];
    }

    public function getPaddockData(): Paddock
    {
        $customerProperty = $this->getCustomerPropertyData();

        return Paddock::create([
            PaddockColumnConstant::NAME => 'Test Paddock',
            PaddockColumnConstant::CUSTOMER_ID => $customerProperty->customer_id,
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => $customerProperty->id,
            PaddockColumnConstant::AREA_IN_HECTARE => 2.5,
        ]);
    }

    public function getCustomerPropertyData(): CustomerProperty
    {
        $regionIds = Region::all()->pluck('id')->toArray();

        $customer = Customer::first();

        return CustomerProperty::create([
            CustomerPropertyColumnConstant::NAME => $this->faker->name(),
            CustomerPropertyColumnConstant::REGION_ID => $regionIds[array_rand($regionIds)],
            CustomerPropertyColumnConstant::CUSTOMER_ID => $customer?->id,
            CustomerPropertyColumnConstant::SETTINGS => [],
            CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER => '',
        ]);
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
            PaddockColumnConstant::NAME,
            PaddockColumnConstant::AREA_IN_HECTARE,
            PaddockColumnConstant::CUSTOMER_ID,
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID,
        ];
    }
}
