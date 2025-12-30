<?php

namespace App\Http\Resources\Optiweigh;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OptiweighKpisResource
 */

/**
 * @OA\Schema (
 *     description="OptiweighKpisResource",
 *     title="OptiweighKpisResource",
 *     schema="OptiweighKpisResource",
 *
 *     @OA\Xml(name="OptiweighKpisResource"),
 *
 *     @OA\Property(property="id", type="integer", example="1"),
 *     @OA\Property(property="customer_property_id", type="integer", example="1"),
 *     @OA\Property(property="avg_weight_on_day", type="integer", example="400"),
 *     @OA\Property(property="animal_count", type="integer", example="50"),
 *     @OA\Property(property="date", type="string", example="2021-07-19 02:22:18"),
 * )
 */
class OptiweighKpisResource extends JsonResource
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
            'avg_weight_on_day' => $this->avg_weight_on_day,
            'animal_count' => $this->animal_count,
            'date' => $this->date,
        ];
    }
}
