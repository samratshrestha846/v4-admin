<?php

namespace App\Swagger\Referrer;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="ReferrerListResource",
 *     description="Referrer List Resource model",
 *
 *     @OA\Xml(
 *         name="ReferrerListResource"
 *     )
 * )
 */
class ReferrerListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Referrer\ReferrerResource[]
     */
    public array $data = [];
}
