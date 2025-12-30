<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="UdoseAg Daily Message Resource",
 *     title="UdoseAg Daily Message Model",
 *     schema="UdoseAgDailyMessageResource",
 *
 *     @OA\Xml(
 *         name="UdoseAgDailyMessageResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="latitude", type="number", example=1),
 *     @OA\Property(property="longitude", type="number", example=1),
 *     @OA\Property(property="message_date", type="string", example="2024-07-26 04:19:14"),
 *     @OA\Property(property="lowest_battery_voltage", type="number", example=1),
 *     @OA\Property(property="highest_battery_voltage", type="number", example=1),
 *     @OA\Property(property="highest_solar_voltage", type="number", example=1),
 *     @OA\Property(property="uptime_percent", type="number", example=1),
 * )
 */
class UdoseAgDailyMessageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'latitude' => $this->resource->getAttribute('latitude'),
            'longitude' => $this->resource->getAttribute('longitude'),
            'message_date' => $this->resource->getAttribute('message_date'),
            'lowest_battery_voltage' => $this->resource->getAttribute('lowest_battery_voltage'),
            'highest_battery_voltage' => $this->resource->getAttribute('highest_battery_voltage'),
            'highest_solar_voltage' => $this->resource->getAttribute('highest_solar_voltage'),
            'uptime_percent' => $this->resource->getAttribute('uptime_percent'),
        ];
    }
}
