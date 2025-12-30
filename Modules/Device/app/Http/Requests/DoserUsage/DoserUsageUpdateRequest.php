<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\DoserUsage;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Device\Models\Concerns\ColumnConstants\DoserUsageColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'DoserUsageUpdateRequest',
    properties: [
        new OAA\Property(
            property: DoserUsageColumnConstant::DOSE_COUNT,
            description: 'Number of doses',
            type: 'number'
        ),
        new OAA\Property(
            property: DoserUsageColumnConstant::PUMP_SECOND,
            description: 'Pump duration in seconds',
            type: 'number'
        ),
        new OAA\Property(
            property: DoserUsageColumnConstant::WATER_IN_LITRE,
            description: 'Water amount in litres',
            type: 'number'
        ),
        new OAA\Property(
            property: DoserUsageColumnConstant::NUTRIENT_IN_LITRE,
            description: 'Nutrient amount in litres',
            type: 'number'
        ),
    ],
    type: 'object',
    xml: new OAA\Xml(name: 'DoserUsageUpdateRequest')
)]
class DoserUsageUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            DoserUsageColumnConstant::DOSE_COUNT => ['filled', 'numeric'],
            DoserUsageColumnConstant::PUMP_SECOND => ['filled', 'numeric'],
            DoserUsageColumnConstant::WATER_IN_LITRE => ['filled', 'numeric'],
            DoserUsageColumnConstant::NUTRIENT_IN_LITRE => ['filled', 'numeric'],
        ];
    }
}
