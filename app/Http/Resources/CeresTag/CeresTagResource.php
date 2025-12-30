<?php

namespace App\Http\Resources\CeresTag;

use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use OpenApi\Annotations as OA;

/**
 * @CeresTagObservationResource
 */

/**
 * @OA\Schema(
 *     description="CeresTagResource Resource",
 *     title="Customer Model",
 *     schema="CeresTagResource",
 *
 *     @OA\Xml(
 *         name="CeresTagResource"
 *     ),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::CUSTOMER_PROPERTY_ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::ESN, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::VID, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::RFID, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::BT_MAC, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::CHARGE_TYPE, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::LINKED_DATE, type="string", format="date"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::FIRST_DATE, type="string", format="date"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT, type="string", format="date"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant::FIRMWARE_VERSION, type="string",),
 * )
 */
class CeresTagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            CeresTagColumnConstant::ID => $this->resource->getAttribute(CeresTagColumnConstant::ID),
            CeresTagColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(CeresTagColumnConstant::CUSTOMER_PROPERTY_ID),
            CeresTagColumnConstant::ESN => $this->resource->getAttribute(CeresTagColumnConstant::ESN),
            CeresTagColumnConstant::VID => $this->resource->getAttribute(CeresTagColumnConstant::VID),
            CeresTagColumnConstant::RFID => $this->resource->getAttribute(CeresTagColumnConstant::RFID),
            CeresTagColumnConstant::BT_MAC => $this->resource->getAttribute(CeresTagColumnConstant::BT_MAC),
            CeresTagColumnConstant::CHARGE_TYPE => $this->resource->getAttribute(CeresTagColumnConstant::CHARGE_TYPE),
            CeresTagColumnConstant::LINKED_DATE => $this->resource->getAttribute(CeresTagColumnConstant::LINKED_DATE),
            CeresTagColumnConstant::BRAND => $this->resource->getAttribute(CeresTagColumnConstant::BRAND),
            CeresTagColumnConstant::FIRST_DATE => $this->resource->getAttribute(CeresTagColumnConstant::FIRST_DATE),
            CeresTagColumnConstant::FIRMWARE_VERSION => $this->resource->getAttribute(CeresTagColumnConstant::FIRMWARE_VERSION),
            CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT => $this->resource->getAttribute(CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT),
            'customer_property' => $this->whenLoaded('customerProperty') ? CustomerPropertyShortResource::make($this->customerProperty) : null,
            'animal_updates' => $this->whenLoaded('animalUpdates') ? $this->resource->getAttribute('animalUpdates') : null,
            'last_communicated_at' => $this->resource->getAttribute(CeresTagColumnConstant::LAST_COMMUNICATED_AT),
        ];
    }
}
