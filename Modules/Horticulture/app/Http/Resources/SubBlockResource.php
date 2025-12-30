<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Sub Block Resource",
 *      title="SubBlock Resource",
 *      schema="SubBlockResource",
 *
 *      @OA\Xml(
 *          name="SubBlockResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::NAME, type="string",  example="Block 1"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::AREA_IN_HECTARES, type="number", format="float"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::BLOCK_ID, type="int"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::CUSTOMER_PROPERTY_ID, type="number", format="int64"),
 * )
 */
class SubBlockResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            SubBlockColumnConstant::NAME => $this->resource->getAttribute(SubBlockColumnConstant::NAME),
            SubBlockColumnConstant::AREA_IN_HECTARES => $this->resource->getAttribute(SubBlockColumnConstant::AREA_IN_HECTARES),
            SubBlockColumnConstant::BLOCK_ID => $this->resource->getAttribute(SubBlockColumnConstant::BLOCK_ID),
            SubBlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(SubBlockColumnConstant::CUSTOMER_PROPERTY_ID),
            'cropable' => $this->resource->getAttribute('crops') ? BlockCropShortResource::make($this->resource->getAttribute('crops')?->first()) : null,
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
        }

        return null;
    }
}
