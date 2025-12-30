<?php

namespace App\Http\Resources\Lab;

use App\Models\Concerns\ColumnConstants\LabSampleTypeColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @LabSampleTypeShortResources
 *
 * @OA\Schema (
 *     title="LabSampleTypeShortResources",
 *     description="Lab Sample Type short resource",
 *     schema="LabSampleTypeShortResources",
 *
 *     @OA\Xml(
 *         name="LabSampleTypeShortResources"
 *     ),
 *
 *     @OA\Property(
 *     property="id",
 *     type="integer",
 *     description="Id of the lab sample type",
 *     example="1"
 *    ),
 *     @OA\Property(
 *     property="name",
 *     type="string",
 *     description="Name of the lab sample type",
 *     example="Pasture"
 *   ),
 * )
 */
class LabSampleTypeShortResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            LabSampleTypeColumnConstant::NAME => $this->resource->getAttribute('name'),
        ];
    }
}
