<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\Customer\CustomerShortResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgInstallationColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="UDose Ag Installation Resource",
 *     title="UDose Ag Installation Resource",
 *     schema="UDoseAgInstallationResource",
 *
 *     @OA\Xml(
 *         name="UDoseAgInstallationResource"
 *     ),
 *
 *     @OA\Property(
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::ID,
 *         type="int",
 *         format="int64"
 *     ),
 *     @OA\Property(
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::DEVICE_ID,
 *         type="int",
 *         format="int64"
 *     ),
 *     @OA\Property(
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::CUSTOMER_ID,
 *         type="int",
 *         format="int64"
 *     ),
 *     @OA\Property(
 *         property="created_at",
 *         type="string",
 *         format="date"
 *     ),
 *     @OA\Property(
 *         property="customer",
 *         type="object"
 *     ),
 *     @OA\Property(
 *         property="device",
 *         type="object"
 *     )
 * )
 */
class UDoseAgInstallationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            UDoseAgInstallationColumnConstant::ID => $this->resource->getAttribute(UDoseAgInstallationColumnConstant::ID),
            UDoseAgInstallationColumnConstant::DEVICE_ID => $this->resource->getAttribute(UDoseAgInstallationColumnConstant::DEVICE_ID),
            UDoseAgInstallationColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(UDoseAgInstallationColumnConstant::CUSTOMER_ID),
            UDoseAgInstallationColumnConstant::ACTION => $this->resource->getAttribute(UDoseAgInstallationColumnConstant::ACTION),
            'created_at' => $this->resource->getAttribute('created_at'),
            'customer' => $this->whenLoaded('customer')
                ? CustomerShortResource::make($this->resource->getAttribute('customer'))
                : null,
            'device' => $this->whenLoaded('device')
                ? DeviceShortResource::make($this->resource->getAttribute('device'))
                : null,
        ];
    }
}
