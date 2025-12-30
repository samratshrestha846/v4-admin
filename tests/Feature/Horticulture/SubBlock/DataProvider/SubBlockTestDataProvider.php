<?php

namespace Tests\Feature\Horticulture\SubBlock\DataProvider;

use App\Models\HortiCulture\Block;
use App\Models\HortiCulture\Paddock;
use App\Models\HortiCulture\SubBlock;
use App\Models\Region;
use BlockColumnConstant;
use Illuminate\Support\Str;
use Modules\Customer\Models\CustomerProperty;
use SubBlockColumnConstant;

trait SubBlockTestDataProvider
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
                    BlockColumnConstant::NAME => 'Sub block name',
                    BlockColumnConstant::AREA_IN_HECTARES => 2.5,
                ],
            ],
        ];
    }

    public function getDetailPayloadStructure(): array
    {
        return [
            'id',
            SubBlockColumnConstant::NAME,
            SubBlockColumnConstant::AREA_IN_HECTARES,
            SubBlockColumnConstant::BLOCK_ID,
            SubBlockColumnConstant::CUSTOMER_PROPERTY_ID,
        ];
    }

    public function insertSubBlockData(): array
    {
        $block = $this->getBlockData();

        $subBlockData = SubBlock::factory(10)->create([
            SubBlockColumnConstant::BLOCK_ID => $block->id,
            SubBlockColumnConstant::CUSTOMER_PROPERTY_ID => $block->{SubBlockColumnConstant::CUSTOMER_PROPERTY_ID},
        ]);

        return [$subBlockData->toArray(), $block->id];
    }

    public function getBlockData(): Block
    {
        $region = Region::first();
        $customerProperty = CustomerProperty::factory()->create([
            CustomerProperty::CUSTOMER_ID => $this->user->customer_id,
            CustomerProperty::REGION_ID => $region->id,
        ]);
        $paddock = Paddock::factory()->create([
            Paddock::CUSTOMER_ID => $customerProperty->customer_id,
            Paddock::CUSTOMER_PROPERTY_ID => $customerProperty->id,
        ]);

        return Block::factory()->create([
            Block::PADDOCK_ID => $paddock->id,
            Block::CUSTOMER_PROPERTY_ID => $paddock->customer_property_id,
        ]);
    }
}
