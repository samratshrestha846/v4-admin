<?php

namespace App\Http\Resources\Lab;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @LabSampleTypeResource
 *
 * @OA\Schema(
 *     title="LabSampleTypeResource",
 *     description="Lab Sample Type Resource",
 *
 *     @OA\Xml(
 *     name="LabSampleTypeResource"
 *    ),
 *
 *     @OA\Property(property="id",type="integer",description="Lab Sample Type ID",example="1"),
 *     @OA\Property(property="name",type="string",description="Lab Sample Type Name",example="Pasture"),
 *     @OA\Property(property="test_types",type="array",description="Test Types",
 *
 *     @OA\Items(
 *
 *              @OA\Property(property="name", type="string", description="Test Type Name", example="Dry Test"),
 *              @OA\Property(property="key", type="string", description="Test Type Key", example="dry_test"),
 *          ),
 *     ),
 *    )
 */
class LabSampleTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array|Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'test_types' => $this->test_types,
            'test_params' => $this->whenLoaded('labTestParams'),
        ];
    }
}
