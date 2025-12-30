<?php

namespace App\Swagger\CeresTag;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="CeresTagListResource",
 *     description="CeresTagListResource List Resource model",
 *
 *     @OA\Xml(
 *         name="CustomerResource"
 *     )
 * )
 */
class CeresTagListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\CeresTag\CeresTagResource[]
     */
    public array $body = [];
}
