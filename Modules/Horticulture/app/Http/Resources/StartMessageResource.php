<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgStartMessageColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="StartMessage Resource",
 *     title="StartMessage Model",
 *     schema="StartMessageResource",
 *
 *     @OA\Xml(
 *         name="StartMessageResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="session_id", type="number", example=1),
 *     @OA\Property(property="message_date", type="string", example="2021-09-01 00:00:00"),
 *     @OA\Property(property="latitude", type="string", example=1.0),
 *     @OA\Property(property="longitude", type="string", example=1.0),
 *     @OA\Property(property="current_tank_pressure", type="string", example=1.0),
 *     @OA\Property(property="current_battery_voltage", type="string", example=1.0),
 *     @OA\Property(property="fertigation_run", type="string", example=1),
 * )
 */
class StartMessageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            UdoseAgStartMessageColumnConstant::UDOSE_AG_ID => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::UDOSE_AG_ID),
            UdoseAgStartMessageColumnConstant::SESSION_ID => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::SESSION_ID),
            UdoseAgStartMessageColumnConstant::MESSAGE_DATE => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::MESSAGE_DATE),
            UdoseAgStartMessageColumnConstant::LATITUDE => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::LATITUDE),
            UdoseAgStartMessageColumnConstant::LONGITUDE => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::LONGITUDE),
            UdoseAgStartMessageColumnConstant::CURRENT_TANK_PRESSURE => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::CURRENT_TANK_PRESSURE),
            UdoseAgStartMessageColumnConstant::CURRENT_BATTERY_VOLTAGE => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::CURRENT_BATTERY_VOLTAGE),
            UdoseAgStartMessageColumnConstant::FERTIGATION_RUN => $this->resource->getAttribute(UdoseAgStartMessageColumnConstant::FERTIGATION_RUN),
        ];
    }
}
