<?php

namespace App\Http\Resources\Optiweigh;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     title="CustomerOptiweighRecordResource",
 *     description="CustomerOptiweighRecordResource",
 *     schema="CustomerOptiweighRecordResource",
 *
 *     @OA\Xml(name="CustomerOptiweighRecordResource"),
 *
 *     @OA\Property(property="id", type="integer", example="1"),
 *     @OA\Property(property="customer_property_id", type="integer", example="1"),
 *     @OA\Property(property="date", type="string", example="2021-07-19 02:22:18"),
 *     @OA\Property(property="eid", type="string", example="942 000043535561"),
 *     @OA\Property(property="vis_id", type="string", example="43535561"),
 *     @OA\Property(property="average_weight", type="integer", example="347.00"),
 *     @OA\Property(property="average_daily_gain", type="integer", example="0.80"),
 *     @OA\Property(property="weight_count", type="integer", example="3"),
 *     @OA\Property(property="session_id", type="integer", example="4992"),
 *     @OA\Property(property="session_name", type="string", example="Chester creek "),
 *     @OA\Property(property="latitude", type="string", example="-19.8419"),
 *     @OA\Property(property="longitude", type="string", example="138.139")
 * )
 */
class CustomerOptiweighRecordResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'customer_property_id' => $this->customer_property_id,
            'date' => $this->date,
            'eid' => $this->eid,
            'vis_id' => $this->vis_id,
            'average_weight' => $this->average_weight,
            'average_daily_gain' => $this->average_daily_gain,
            'weight_count' => $this->weight_count,
            'session_id' => $this->session_id,
            'session_name' => $this->session_name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
