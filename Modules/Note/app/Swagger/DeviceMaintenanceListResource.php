<?php

namespace Modules\Note\Swagger;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="DeviceMaintenanceListResource",
 *     description="Device Maintenance Resource model",
 *
 *     @OA\Xml(
 *         name="DeviceMaintenanceListResource"
 *     )
 * )
 */
class DeviceMaintenanceListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Note\Http\Resources\SupplementRefillResource[]
     */
    public array $data = [];
}
