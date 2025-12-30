<?php

namespace App\Swagger\Site\UDose;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="UDoseSiteDropdownResource",
 *     description="UDose Site Dropdown Resource model",
 *
 *     @OA\Xml(
 *         name="UDoseSiteDropdownResource"
 *     )
 * )
 */
class UDoseSiteDropdownResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Site\Http\Responses\UdoseSites\SiteShortResource[]
     */
    public array $data = [];
}
