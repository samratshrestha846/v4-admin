<?php

namespace App\Swagger\SiteFollowUp;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="SiteFollowUpListResource",
 *     description="SiteFollowUp List Resource model",
 *
 *     @OA\Xml(
 *     name="SiteFollowUpListResource"
 *   )
 * )
 */
class SiteFollowUpListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\SiteFollowUp\SiteFollowUpResource[]
     */
    public array $data = [];
}
