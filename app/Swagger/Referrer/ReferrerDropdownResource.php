<?php

namespace App\Swagger\Referrer;

use App\Swagger\Resources\ListResource;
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
class ReferrerDropdownResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Referrer\ReferrerShortResource[]
     */
    public array $data = [];
}
