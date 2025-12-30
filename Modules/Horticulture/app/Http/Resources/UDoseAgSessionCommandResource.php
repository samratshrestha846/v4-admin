<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionCommandColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'UDoseAgSessionCommandResource',
    title: 'UDose Ag Session Command Resource',
    properties: [
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID, description: 'udose_ag_id', type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS, description: 'udose_ag_id', type: 'array', items: new OAA\Items

        ),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::PADDOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::BLOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::FERTILIZER_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::REQUEST_MESSAGE, type: 'string', example: 'Need to stop due to of irrigation completion'),
    ]
)]
class UDoseAgSessionCommandResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            UdoseAgSessionCommandColumnConstant::ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::ID),
            UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID),
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS),
            UdoseAgSessionCommandColumnConstant::REQUEST_MESSAGE => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::REQUEST_MESSAGE),
            UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID),
            UdoseAgSessionCommandColumnConstant::PADDOCK_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::PADDOCK_ID),
            UdoseAgSessionCommandColumnConstant::BLOCK_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::BLOCK_ID),
            UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID),
            UdoseAgSessionCommandColumnConstant::FERTILIZER_ID => $this->resource->getAttribute(UdoseAgSessionCommandColumnConstant::FERTILIZER_ID),
        ];
    }
}
