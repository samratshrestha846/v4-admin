<?php

namespace Modules\Note\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="Dit user Resource Resource",
 *     title="DIT User Resource Model",
 *     schema="DitUserResource",
 *
 *     @OA\Xml(
 *         name="DitUserResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="name", type="number", example=1),
 *     @OA\Property(property="email", type="string"),
 *     @OA\Property(property="position", type="string"),
 *
 * )
 */
class DitUserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'name' => $this->resource->getAttribute('name'),
            'email' => $this->resource->getAttribute('email'),
            'position' => $this->resource->getAttribute('position'),
        ];
    }
}
