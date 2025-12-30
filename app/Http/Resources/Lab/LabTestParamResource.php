<?php

namespace App\Http\Resources\Lab;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @LabTestParamResource
 *
 * @OA\Schema (
 *     title="LabTestParamResource",
 *     description="Lab Test Param Resource",
 *
 *     @OA\Xml (
 *     name="LabTestParamResource"
 *    ),
 *
 *     @OA\Property (property="id", type="integer", description="Id of the lab test param"),
 *     @OA\Property (property="lab_sample_type_id", type="integer", description="Lab sample type id"),
 *     @OA\Property (property="test_type", type="string", description="Test type"),
 *     @OA\Property (property="params", type="array", description="Params",
 *
 *     @OA\Items(
 *
 *         @OA\Property(property="key", type="string", description="Key of the param", example="dry_matter"),
 *         @OA\Property(property="unit", type="string", description="Unit of the param", example="%"),
 *     @OA\Property(property="name", type="string", description="Name of the param", example="Dry Matter"),
 *     )
 * )
 * )
 */
class LabTestParamResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'lab_sample_type_id' => $this->resource->getAttribute('lab_sample_type_id'),
            'test_type' => $this->resource->getAttribute('test_type'),
            'params' => $this->resource->getAttribute('params'),
        ];
    }
}
