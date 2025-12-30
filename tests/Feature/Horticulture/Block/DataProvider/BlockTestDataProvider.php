<?php

namespace Tests\Feature\Horticulture\Block\DataProvider;

use App\Models\Region;
use Faker\Generator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Modules\Horticulture\Models\Paddock;

trait BlockTestDataProvider
{
    public function getInvalidData(): array
    {
        return [
            'name.required' => ['data' => ['name' => ''], 'column' => 'name'],
            'name.max' => ['data' => ['name' => Str::random(300)], 'column' => 'name'],
            'name.string' => ['data' => ['name' => 1234.98797], 'column' => 'name'],
            'area_in_hectares.required' => ['data' => ['area_in_hectares' => ''], 'column' => 'area_in_hectares'],
            'area_in_hectares.string' => [
                'data' => ['area_in_hectares' => 'hello world'],
                'column' => 'area_in_hectares',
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
        return [
            [
                [
                    BlockColumnConstant::NAME => 'UDose Ag Name',
                    BlockColumnConstant::AREA_IN_HECTARES => 2.5,
                ],
            ],
        ];
    }

    public function insertBlockData(): array
    {
        $paddock = $this->getPaddockData();
        /** @var Generator $faker */
        $faker = $this->faker;
        $blockData = [];
        for ($i = 0; $i < 10; $i++) {
            $blockData[] = [
                BlockColumnConstant::NAME => $faker->name(),
                BlockColumnConstant::AREA_IN_HECTARES => $faker->numberBetween(1, 3000),
                BlockColumnConstant::PADDOCK_ID => $paddock->id,
                BlockColumnConstant::CUSTOMER_PROPERTY_ID => $paddock->{BlockColumnConstant::CUSTOMER_PROPERTY_ID},
            ];
        }
        Block::upsert($blockData, BlockColumnConstant::NAME);

        return [Block::all()->toArray(), $paddock->id];
    }

    public function getPaddockData(): Model
    {
        $customerProperty = CustomerProperty::create($this->getCustomerPropertyData());

        return Paddock::create([
            PaddockColumnConstant::NAME => 'Paddock 1',
            PaddockColumnConstant::AREA_IN_HECTARE => 2.5,
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => $customerProperty->id,
            PaddockColumnConstant::CUSTOMER_ID => $customerProperty->customer_id,
        ]);
    }

    public function getCustomerPropertyData(): array
    {
        $regionIds = Region::all()->pluck('id')->toArray();

        $customer = Customer::first();

        return [
            CustomerPropertyColumnConstant::NAME => $this->faker->name(),
            CustomerPropertyColumnConstant::REGION_ID => $regionIds[array_rand($regionIds)],
            CustomerPropertyColumnConstant::CUSTOMER_ID => $customer?->id,
            CustomerPropertyColumnConstant::SETTINGS => [],
            CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER => '',
        ];
    }

    public function getDetailPayloadStructure(): array
    {
        return [
            'id',
            BlockColumnConstant::NAME,
            BlockColumnConstant::AREA_IN_HECTARES,
            BlockColumnConstant::PADDOCK_ID,
            BlockColumnConstant::CUSTOMER_PROPERTY_ID,
        ];
    }
}
