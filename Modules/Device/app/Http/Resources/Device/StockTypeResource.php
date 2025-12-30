<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StockTypeResource',
    description: 'Stock Type Resource',
    properties: [
        new OA\Property(
            property: StockTypeColumnConstant::ID,
            type: 'integer',
            format: 'int64',
            example: 1
        ),
        new OA\Property(
            property: StockTypeColumnConstant::NAME,
            type: 'string'
        ),
        new OA\Property(
            property: StockTypeColumnConstant::SLUG,
            type: 'string'
        ),
        new OA\Property(
            property: StockTypeColumnConstant::STATUS,
            type: 'number',
            example: 1
        ),
    ],
    xml: new OA\Xml(name: 'StockTypeResource')
)]
class StockTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            StockTypeColumnConstant::ID => $this->resource->getAttribute(StockTypeColumnConstant::ID),
            StockTypeColumnConstant::SLUG => $this->resource->getAttribute(StockTypeColumnConstant::SLUG),
            StockTypeColumnConstant::NAME => $this->resource->getAttribute(StockTypeColumnConstant::NAME),
        ];
    }
}
