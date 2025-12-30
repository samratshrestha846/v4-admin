<?php

namespace App\Swagger\Device;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="SiteLocationListResource",
 *     description="Device Logs",
 *
 *     @OA\Xml(
 *         name="SiteLocationListResource"
 *     )
 * )
 */
class SiteLocationListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="body",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Site\Http\Responses\SiteLocation\SiteLocationResource[]
     */
    public array $body = [];
}
