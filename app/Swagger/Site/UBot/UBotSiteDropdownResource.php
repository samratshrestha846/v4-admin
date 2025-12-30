<?php

namespace App\Swagger\Site\UBot;

use App\Swagger\Resources\ListResource;

/**
 * @OA\Schema(
 *     title="UBotSiteDropdownResource",
 *     description="UBot Site Dropdown Resource model",
 *
 *     @OA\Xml(
 *         name="UBotSiteDropdownResource"
 *     )
 * )
 */
class UBotSiteDropdownResource extends ListResource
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
