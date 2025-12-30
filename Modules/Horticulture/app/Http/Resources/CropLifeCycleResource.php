<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Crop Life Cycle Resource",
 *      title="Crop Life Cycle Resource",
 *      schema="CropLifeCycleResource",
 *
 *      @OA\Xml(
 *          name="CropLifeCycleResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::CROP_ID, type="integer", example="1"),
 *      @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::CROP_STAGE_NAME, type="string",  example="Ripe"),
 *      @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::STARTED_IN_DAYS, type="integer", example="90"),
 *      @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::ENDED_IN_DAYS, type="integer", example="90"),
 * )
 */
class CropLifeCycleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            CropLifeCycleColumnConstant::CROP_ID => $this->resource->getAttribute('crop_id'),
            CropLifeCycleColumnConstant::CROP_STAGE_NAME => $this->resource->getAttribute('crop_stage_name'),
            CropLifeCycleColumnConstant::STARTED_IN_DAYS => $this->resource->getAttribute('started_in_days'),
            CropLifeCycleColumnConstant::ENDED_IN_DAYS => $this->resource->getAttribute('ended_in_days'),
            'crop' => $this->whenLoaded('crop', CropResource::make($this->resource->crop)),
        ];
    }
}
