<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\Customer\CustomerShortResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;

/**
 * @OA\Schema (
 *      description="UDose Ag Resource",
 *      title="UDose Ag Resource",
 *      schema="UDoseAgResource",
 *
 *      @OA\Xml(
 *          name="UDoseAgResource"
 *      ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::NAME, type="string",  format="123"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::SERIAL_NUMBER, type="string"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::STATUS, type="int",  format="int64", example=1),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::TRAILER_NO, type="string",  example="00090898698"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::IS_ALARMED, type="bool",),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::IS_RUNNING, type="bool",),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::COMMUNICATED_AT, type="string",  format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::CUSTOMER_ID, type="int",  format="int64"),
 * )
 */
class UDoseAgResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            UDoseAgColumnConstant::DEVICE_ID => $this->resource->getAttribute(UDoseAgColumnConstant::DEVICE_ID),
            UDoseAgColumnConstant::NAME => $this->resource->getAttribute(UDoseAgColumnConstant::NAME),
            UDoseAgColumnConstant::SERIAL_NUMBER => $this->resource->getAttribute(UDoseAgColumnConstant::SERIAL_NUMBER),
            UDoseAgColumnConstant::STATUS => (int) $this->resource->getAttribute(UDoseAgColumnConstant::STATUS),
            UDoseAgColumnConstant::TRAILER_NO => $this->resource->getAttribute(UDoseAgColumnConstant::TRAILER_NO),
            UDoseAgColumnConstant::IS_ALARMED => $this->resource->getAttribute(UDoseAgColumnConstant::IS_ALARMED),
            UDoseAgColumnConstant::IS_RUNNING => $this->resource->getAttribute(UDoseAgColumnConstant::IS_RUNNING),
            UDoseAgColumnConstant::COMMUNICATED_AT => $this->resource->getAttribute(UDoseAgColumnConstant::COMMUNICATED_AT),
            UDoseAgColumnConstant::INSTALLED_AT => $this->resource->getAttribute(UDoseAgColumnConstant::INSTALLED_AT),
            UDoseAgColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(UDoseAgColumnConstant::CUSTOMER_ID),
            'customer' => $this->whenLoaded('customer') ? CustomerShortResource::make($this->resource->getAttribute('customer')) : null,
            'device' => $this->whenLoaded('device') ? DeviceShortResource::make($this->resource->getAttribute('device')) : null,
        ];
    }
}
