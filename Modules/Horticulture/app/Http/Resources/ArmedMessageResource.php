<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\ArmedMessageColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ArmedMessageResource",
 *     title="ArmedMessage Model",
 *     description="ArmedMessage Resource",
 *
 *     @OA\Xml(name="ArmedMessageResource"),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="session_id", type="number", example=1),
 *     @OA\Property(property="message_date", type="string", example="2021-09-01 00:00:00"),
 *     @OA\Property(property="minimum_flowrate", type="number", example=1.0),
 *     @OA\Property(property="prefert_minutes", type="number", example=1),
 *     @OA\Property(property="prefert_units", type="string", example=""),
 *     @OA\Property(property="prefert_volume", type="number", example=1.0),
 *     @OA\Property(property="fertigation_duration_minutes", type="number", example=1),
 *     @OA\Property(property="fertigation_volume_litres", type="number", example=1.0),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ArmedMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            ArmedMessageColumnConstant::ID => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::ID),

            ArmedMessageColumnConstant::SESSION_ID => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::SESSION_ID),

            ArmedMessageColumnConstant::MESSAGE_DATE => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::MESSAGE_DATE),

            ArmedMessageColumnConstant::MINIMUM_FLOWRATE => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::MINIMUM_FLOWRATE),

            ArmedMessageColumnConstant::PREFERT_MINUTES => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::PREFERT_MINUTES),

            ArmedMessageColumnConstant::PREFERT_UNITS => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::PREFERT_UNITS),

            ArmedMessageColumnConstant::PREFERT_VOLUME => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::PREFERT_VOLUME),

            ArmedMessageColumnConstant::FERTIGATION_DURATION_MINUTES => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::FERTIGATION_DURATION_MINUTES),

            ArmedMessageColumnConstant::FERTIGATION_VOLUME_LITRES => $this->resource
                ->getAttribute(ArmedMessageColumnConstant::FERTIGATION_VOLUME_LITRES),

            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),
        ];
    }
}
