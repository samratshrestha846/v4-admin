<?php

namespace App\Swagger\HortiCulture;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="UDoseAgListResource",
 *     description="UDose Ag List Resource model",
 *
 *     @OA\Xml(
 *         name="UDoseAgListResource"
 *     )
 * )
 */
class UDoseAgListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\HortiCulture\UDoseAgResource[]
     */
    public array $data = [];
}
