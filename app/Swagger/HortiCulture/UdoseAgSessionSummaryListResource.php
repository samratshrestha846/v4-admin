<?php

namespace App\Swagger\HortiCulture;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="UdoseAgSessionSummaryResource",
 *     description="UdoseAg Session Summary List Resource model",
 *
 *     @OA\Xml(
 *         name="UdoseAgSessionSummaryResource"
 *     )
 * )
 */
class UdoseAgSessionSummaryListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Horticulture\Http\Resources\UdoseAgSessionSummaryResource[]
     */
    public array $data = [];
}
