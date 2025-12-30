<?php

namespace App\Swagger\Site\UBot;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="UBotSiteListResource",
 *     description="UBot List Resource model",
 *
 *     @OA\Xml(
 *         name="UBotSiteListResource"
 *     )
 * )
 */
class UBotSiteListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Site\Http\Responses\UBotSite\UbotSiteResource[]
     */
    public array $data = [];
}
