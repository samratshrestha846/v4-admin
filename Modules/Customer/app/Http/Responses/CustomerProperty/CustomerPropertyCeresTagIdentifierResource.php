<?php

namespace Modules\Customer\Http\Responses\CustomerProperty;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *     description="Customer Property Ceres Tag Identifier Resource Model",
 *     title="Customer Property Ceres Tag Identifier  model",
 *     schema="CustomerPropertyCeresTagIdentifierResource",
 *
 *     @OA\Xml(
 *     name="CustomerPropertyCeresTagIdentifierResource"
 *    ),
 *
 *     @OA\Property (property="DisplayName", type="string", description="Display Name", title="Display Name", example="Brunnet"),
 *     @OA\Property (property="Identifier", type="string", format="uuid", description="Identifier", title="Identifier"),
 * )
 */
class CustomerPropertyCeresTagIdentifierResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'DisplayName' => $this->resource->getAttribute('name'),
            'Identifier' => $this->resource->getAttribute('cerestag_identifier'),
        ];
    }
}
