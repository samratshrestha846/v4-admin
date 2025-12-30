<?php

namespace App\Swagger\CeresTag;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="CeresTagAlertListResource",
 *     description="CeresTagAlertListResource List Resource model",
 *
 *     @OA\Xml(
 *         name="CeresTagAlertListResource"
 *     )
 * )
 */
class CeresTagAlertListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\CeresTag\CeresTagAlertResource[]
     */
    public array $body = [];
}
