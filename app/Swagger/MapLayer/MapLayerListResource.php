<?php

namespace App\Swagger\MapLayer;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="MapLayerResource",
 *     description="Map Layer List Resource model",
 *
 *     @OA\Xml(
 *         name="MapLayerResource"
 *     )
 * )
 */
class MapLayerListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\MapLayer\MapLayerResource[]
     */
    public array $data = [];
}
