<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAA;

#[OAA\Schema(schema: 'RoleResource', title: 'Role Resource', description: 'Detailed Role Resource', properties: [
    new OAA\Property(property: 'id', description: 'Role ID', type: 'integer', example: 1),
    new OAA\Property(property: 'name', description: 'Name', type: 'string', example: 'create_user'),
    new OAA\Property(property: 'platform', description: 'Platform', type: 'string', example: 'Uhub'),
    new OAA\Property(
        property: 'permissions', description: 'Permissions', type: 'array', items: new OAA\Items(
            ref: '#/components/schemas/PermissionResource'
        )
    ),
])]
class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'name' => $this->resource->getAttribute('name'),
            'platform' => $this->resource->getAttribute('platform'),
            'permissions' => $this->whenLoaded('permissions') ? PermissionResource::collection($this->resource->getAttribute('permissions')) : [],
        ];
    }
}
