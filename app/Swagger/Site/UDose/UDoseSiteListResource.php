<?php

namespace App\Swagger\Site\UDose;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="UDoseSiteListResource",
 *     description="UDose List Resource model",
 *
 *     @OA\Xml(
 *         name="UDoseSiteListResource"
 *     )
 * )
 */
class UDoseSiteListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Site\Http\Responses\UdoseSites\SiteResource[]
     */
    public array $data = [];
}
