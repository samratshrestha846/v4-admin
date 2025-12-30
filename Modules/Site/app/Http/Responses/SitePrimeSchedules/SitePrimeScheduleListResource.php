<?php

namespace Modules\Site\Http\Responses\SitePrimeSchedules;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="SitePrimeScheduleListResource",
 *     description="SitePrimeSchedule List Resource model",
 *
 *     @OA\Xml(
 *         name="SitePrimeScheduleListResource"
 *     )
 * )
 */
class SitePrimeScheduleListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var SitePrimeScheduleResource[]
     */
    public array $data = [];
}
