<?php

namespace App\Swagger\HortiCulture;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="CropLifeCycleListResource",
 *     description="Crop Life Cycle List Resource model",
 *
 *     @OA\Xml(
 *         name="CropLifeCycleListResource"
 *     )
 * )
 */
class CropLifeCycleListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\HortiCulture\CropLifeCycleResource[]
     */
    public array $data = [];
}
