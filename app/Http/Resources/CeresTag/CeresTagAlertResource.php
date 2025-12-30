<?php

namespace App\Http\Resources\CeresTag;

use App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @CeresTagAlertResource
 */

/**
 * @OA\Schema(
 *     description="CeresTagAlertResource Resource",
 *     title="Customer Model",
 *     schema="CeresTagAlertResource",
 *
 *     @OA\Xml(
 *         name="CeresTagAlertResource"
 *     ),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::CUSTOMER_PROPERTY_ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::ESN, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::ALERT_TYPE, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::ALERT_TIMESTAMP, type="string",format="date"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::LATITUDE, type="number",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant::LONGITUDE, type="number",),
 * )
 */
class CeresTagAlertResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            CeresTagAlertColumnConstant::ID => $this->resource->getAttribute(CeresTagAlertColumnConstant::ID),
            CeresTagAlertColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(CeresTagAlertColumnConstant::CUSTOMER_PROPERTY_ID),
            CeresTagAlertColumnConstant::ESN => $this->resource->getAttribute(CeresTagAlertColumnConstant::ESN),
            CeresTagAlertColumnConstant::ALERT_TYPE => $this->resource->getAttribute(CeresTagAlertColumnConstant::ALERT_TYPE),
            CeresTagAlertColumnConstant::ALERT_TIMESTAMP => $this->resource->getAttribute(CeresTagAlertColumnConstant::ALERT_TIMESTAMP),
            CeresTagAlertColumnConstant::LATITUDE => $this->resource->getAttribute(CeresTagAlertColumnConstant::LATITUDE),
            CeresTagAlertColumnConstant::LONGITUDE => $this->resource->getAttribute(CeresTagAlertColumnConstant::LONGITUDE),
        ];
    }
}
