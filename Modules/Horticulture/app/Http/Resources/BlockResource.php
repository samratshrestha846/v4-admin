<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Block Resource",
 *      title="Block Resource",
 *      schema="BlockResource",
 *
 *      @OA\Xml(
 *          name="BlockResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::NAME, type="string",  example="Block 1"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::AREA_IN_HECTARES, type="number", format="float"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::PADDOCK_ID, type="int"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::CUSTOMER_PROPERTY_ID, type="number", format="int64"),
 * )
 */
class BlockResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            BlockColumnConstant::NAME => $this->resource->getAttribute(BlockColumnConstant::NAME),
            BlockColumnConstant::AREA_IN_HECTARES => $this->resource->getAttribute(
                BlockColumnConstant::AREA_IN_HECTARES
            ),
            BlockColumnConstant::PADDOCK_ID => $this->resource->getAttribute(BlockColumnConstant::PADDOCK_ID),
            BlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(
                BlockColumnConstant::CUSTOMER_PROPERTY_ID
            ),
            'sub_blocks_count' => (int) $this->resource->getAttribute('sub_blocks_count'),
            'cropable' => $this->whenLoaded('crops') && $this->resource->getAttribute('crops') ? BlockCropShortResource::make(
                $this->resource->getAttribute('crops')?->first()
            ) : null,
            'crop_life_cycle_stage' => $this->getLifeCycleStage(),
        ];
    }

    private function getLifeCycleStage(): ?array
    {
        if ($this->resource->getAttribute('crops')?->first()) {
            $dateFrom = $this->resource->getAttribute('crops')?->first()->date_from;
            $plantingDate = Carbon::parse($dateFrom);
            $today = Carbon::today();
            $daysOfPlantation = $today->diffInDays($plantingDate);
            if (isset($this->resource->crops->first()->toArray()['crop']) && isset($this->resource->crops->first()->toArray()['crop']['life_cycle'])) {
                $lifeCycles = $this->resource->crops->first()->toArray()['crop']['life_cycle'];
                $stages = array_filter($lifeCycles, function ($item) use ($daysOfPlantation) {
                    return $item['started_in_days'] <= $daysOfPlantation && $item['ended_in_days'] >= $daysOfPlantation;
                });

                $stages = array_values($stages);
                if (count($stages)) {
                    return $stages[0];
                }
            }

            return null;
        }

        return null;
    }
}
