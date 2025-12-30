<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'PermissionResource',
    title: 'Permission Resource',
    description: 'Detailed Role Resource',
    properties: [
        new OAA\Property(property: 'id', description: 'Permission ID', type: 'integer', example: 1),
        new OAA\Property(property: 'name', description: 'Name', type: 'string', example: 'Create Device'),
        new OAA\Property(property: 'label', description: 'Label', type: 'string', example: 'Device'),
        new OAA\Property(property: 'module', description: 'module', type: 'string', example: 'User'),
    ]
)]
class PermissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'name' => $this->resource->getAttribute('name'),
            'label' => $this->resource->getAttribute('label'),
            'module' => $this->resource->getAttribute('module'),
        ];
    }
}
