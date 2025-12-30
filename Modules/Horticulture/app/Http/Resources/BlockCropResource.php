<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant;
use OpenApi\Annotations\OpenApi as OA;

/**
 * @OA\Schema (
 *      description="Sub block/ Block Resource",
 *      title="Blcok/Subblock Resource",
 *      schema="BlockCropResource",
 *
 *      @OA\Xml(
 *          name="BlockCropResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::DATE_FROM, type="string",  format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::DATE_TO, type="string", format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::PADDOCK_ID, type="int"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::CROP_ID, type="number", format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::NUMBER_OF_PLANTS, type="number", format="int64"),
 * )
 */
class BlockCropResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            BlockCropColumnConstant::ID => $this->resource->getAttribute('id'),
            BlockCropColumnConstant::DATE_FROM => $this->resource->getAttribute(BlockCropColumnConstant::DATE_FROM),
            BlockCropColumnConstant::DATE_TO => $this->resource->getAttribute(BlockCropColumnConstant::DATE_TO),
            BlockCropColumnConstant::NUMBER_OF_PLANTS => $this->resource->getAttribute(BlockCropColumnConstant::NUMBER_OF_PLANTS),
            'crop' => $this->whenLoaded('crop') ? CropResource::make($this->resource->crop) : null,
            'cropable_type' => $this->resource->cropable_type,
            'cropable' => $this->getCropableResource(),
        ];
    }

    private function getCropableResource(): JsonResource
    {
        return $this->resource->cropable_type === 'subblock' ? SubBlockResource::make($this->resource->cropable) : BlockResource::make($this->resource->cropable);
    }
}
