<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Crop Resource",
 *      title="Crop Resource",
 *      schema="CropResource",
 *
 *      @OA\Xml(
 *          name="CropResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant::NAME, type="string",  example="Potato"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant::LIFE_SPAN_IN_DAYS, type="integer", example="90"),
 * )
 */
class CropResource extends JsonResource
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
            CropColumnConstant::NAME => $this->resource->getAttribute(CropColumnConstant::NAME),
            CropColumnConstant::LIFE_SPAN_IN_DAYS => $this->resource->getAttribute(CropColumnConstant::LIFE_SPAN_IN_DAYS),
        ];
    }
}
