<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant;

class BlockCropShortResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            BlockCropColumnConstant::ID => $this->resource->getAttribute('id'),
            BlockCropColumnConstant::DATE_FROM => $this->resource->getAttribute(BlockCropColumnConstant::DATE_FROM),
            BlockCropColumnConstant::DATE_TO => $this->resource->getAttribute(BlockCropColumnConstant::DATE_TO),
            BlockCropColumnConstant::NUMBER_OF_PLANTS => $this->resource->getAttribute(BlockCropColumnConstant::NUMBER_OF_PLANTS),
            'crop' => $this->whenLoaded('crop') ? CropResource::make($this->resource->crop) : null,
        ];
    }

    private function getCropableResource(): JsonResource
    {
        return $this->resource->cropable_type === 'subblock' ? SubBlockResource::make($this->resource->cropable) : BlockResource::make($this->resource->cropable);
    }
}
