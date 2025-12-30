<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgEndOfRunColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="EndOfRun Resource",
 *     title="EndOfRun Model",
 *     schema="EndOfRunResource",
 *
 *     @OA\Xml(
 *         name="EndOfRunResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="session_id", type="number", example=1),
 *     @OA\Property(property="message_date", type="string", example="2021-09-01 00:00:00"),
 *     @OA\Property(property="prefertigation_litres_water", type="number", example=1.0),
 *     @OA\Property(property="fertigation_litres_water", type="number", example=1.0),
 *     @OA\Property(property="post_fertigation_litres_water", type="number", example=1.0),
 *     @OA\Property(property="fertigation_litres_fertiliser", type="number", example=1.0),
 *     @OA\Property(property="stop_reason", type="string", example=""),
 *     @OA\Property(property="final_tank_pressure", type="number", example=1.0),
 *     @OA\Property(property="final_battery_voltage", type="string", example=1.0),
 * )
 */
class EndOfRunResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            UdoseAgEndOfRunColumnConstant::UDOSE_AG_ID => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::UDOSE_AG_ID),
            UdoseAgEndOfRunColumnConstant::SESSION_ID => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::SESSION_ID),
            UdoseAgEndOfRunColumnConstant::MESSAGE_DATE => $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::MESSAGE_DATE),
            UdoseAgEndOfRunColumnConstant::PREFERTIGATION_LITRES_WATER => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::PREFERTIGATION_LITRES_WATER),
            UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_WATER => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_WATER),
            UdoseAgEndOfRunColumnConstant::POST_FERTIGATION_LITRES_WATER => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::POST_FERTIGATION_LITRES_WATER),
            UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_FERTILISER => (int) $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_FERTILISER),
            UdoseAgEndOfRunColumnConstant::STOP_REASON => $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::STOP_REASON),
            UdoseAgEndOfRunColumnConstant::FINAL_TANK_PRESSURE => $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::FINAL_TANK_PRESSURE),
            UdoseAgEndOfRunColumnConstant::FINAL_BATTERY_VOLTAGE => $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::FINAL_BATTERY_VOLTAGE),
            UdoseAgEndOfRunColumnConstant::TOTAL_RUN_BATTERY_AMP_HOURS => $this->resource->getAttribute(UdoseAgEndOfRunColumnConstant::TOTAL_RUN_BATTERY_AMP_HOURS),
        ];
    }
}
