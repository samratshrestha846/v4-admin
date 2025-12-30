<?php

namespace App\Swagger\HortiCulture;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="CropListResource",
 *     description="Crop List Resource model",
 *
 *     @OA\Xml(
 *         name="CropListResource"
 *     )
 * )
 */
class CropListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\HortiCulture\CropResource[]
     */
    public array $data = [];
}
