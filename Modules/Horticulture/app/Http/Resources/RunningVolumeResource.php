<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgRunningVolumeColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="RunningVolume Resource",
 *     title="RunningVolume Model",
 *     schema="RunningVolumeResource",
 *
 *     @OA\Xml(
 *         name="RunningVolumeResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="session_id", type="number", example=1),
 *     @OA\Property(property="message_date", type="string", example="2021-09-01 00:00:00"),
 *     @OA\Property(property="water_flow", type="number", example=1.0),
 *     @OA\Property(property="fertiliser_flow", type="number", example=1.0),
 *     @OA\Property(property="max_pressure_in_20bins", type="number", example=1.0),
 * )
 */
class RunningVolumeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            UdoseAgRunningVolumeColumnConstant::UDOSE_AG_ID => $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::UDOSE_AG_ID),
            UdoseAgRunningVolumeColumnConstant::SESSION_ID => $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::SESSION_ID),
            UdoseAgRunningVolumeColumnConstant::MESSAGE_DATE => $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::MESSAGE_DATE),
            UdoseAgRunningVolumeColumnConstant::WATER_FLOW => (int) $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::WATER_FLOW),
            UdoseAgRunningVolumeColumnConstant::FERTILISER_FLOW => (int) $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::FERTILISER_FLOW),
            UdoseAgRunningVolumeColumnConstant::MAX_PRESSURE_IN_20BINS => (int) $this->resource->getAttribute(UdoseAgRunningVolumeColumnConstant::MAX_PRESSURE_IN_20BINS),

        ];
    }
}
