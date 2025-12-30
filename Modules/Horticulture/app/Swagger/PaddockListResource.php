<?php

namespace Modules\Horticulture\Swagger;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="PaddockListResource",
 *     description="UDose Ag List Resource model",
 *
 *     @OA\Xml(
 *         name="PaddockListResource"
 *     )
 * )
 */
class PaddockListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Horticulture\Http\Resources\PaddockResource[]
     */
    public array $data = [];
}
