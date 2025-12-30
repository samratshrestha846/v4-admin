<?php

namespace Modules\Note\Swagger;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="SupplementRefillListResource",
 *     description="Supplement Refill List Resource model",
 *
 *     @OA\Xml(
 *         name="SupplementRefillListResource"
 *     )
 * )
 */
class SupplementRefillListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Body",
     *     description="Body wrapper"
     * )
     *
     * @var \Modules\Note\Http\Resources\DeviceMaintenanceResource[]
     */
    public array $body = [];
}
