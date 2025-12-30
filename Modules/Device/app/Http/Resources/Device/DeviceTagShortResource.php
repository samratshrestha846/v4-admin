<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceTagShortResource',
    description: 'Short Device Tag Resource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', format: 'int64'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'slug', type: 'string'),
    ],
    xml: new OA\Xml(name: 'DeviceTagShortResource')
)]
class DeviceTagShortResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'name' => $this->resource->getAttribute('name'),
            'slug' => $this->resource->getAttribute('slug'),
        ];
    }
}
