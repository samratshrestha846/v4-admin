<?php

namespace App\Http\Resources\CeresTag;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @CeresTagObservationDetailResource
 */

/**
 * @OA\Schema(
 *     description="CeresTagObservationDetailResource Resource",
 *     title="Customer Model",
 *     schema="CeresTagObservationDetailResource",
 *
 *     @OA\Xml(
 *         name="CeresTagObservationDetailResource"
 *     ),
 *
 *     @OA\Property(property="esn", type="string", example="Feature"),
 *     @OA\Property(property="data", type="object", properties={
 *         @OA\Property(property="Latitude", type="number", example=-19.897098),
 *         @OA\Property(property="Longitude", type="number", example=146.897098),
 *         @OA\Property(property="Activity1", type="number", example=1),
 *         @OA\Property(property="Activity2", type="string", example="asd"),
 *         @OA\Property(property="Activity3", type="string", example="asd"),
 *         @OA\Property(property="Activity4", type="string", example="asd"),
 *         @OA\Property(property="Temperature", type="string", format="datetime"),
 *         @OA\Property(property="Location_Accuracy", type="number"),
 *     }),
 * )
 */
class CeresTagObservationDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [

            'datetime' => $this->resource->getAttribute('observation_date'),
            'esn' => $this->resource->getAttribute('esn'),
            'customer_property_id' => $this->resource->getAttribute('customer_property_id'),
            'data' => $this->resource->getAttribute('data'),
        ];
    }
}
