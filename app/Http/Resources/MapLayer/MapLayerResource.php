<?php

namespace App\Http\Resources\MapLayer;

use App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *      description="MapLayer Resource",
 *      title="MapLayer Resource",
 *      schema="MapLayerResource",
 *
 *      @OA\Xml(
 *          name="MapLayerResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant::NAME, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant::FEATURE_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant::LABEL_VISIBLE_LEVEL, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant::VISIBLE_ZOOM_LEVEL, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant::STYLE, type="object"),
 *  )
 */
class MapLayerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            MapLayerColumnConstant::NAME => $this->resource->getAttribute(MapLayerColumnConstant::NAME),
            MapLayerColumnConstant::FEATURE_TYPE => $this->resource->getAttribute(MapLayerColumnConstant::FEATURE_TYPE),
            MapLayerColumnConstant::LABEL_VISIBLE_LEVEL => $this->resource->getAttribute(
                MapLayerColumnConstant::LABEL_VISIBLE_LEVEL
            ),
            MapLayerColumnConstant::VISIBLE_ZOOM_LEVEL => $this->resource->getAttribute(
                MapLayerColumnConstant::VISIBLE_ZOOM_LEVEL
            ),
            MapLayerColumnConstant::STYLE => $this->resource->getAttribute(MapLayerColumnConstant::STYLE),
        ];
    }
}
