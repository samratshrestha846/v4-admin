<?php

namespace App\Swagger\Device;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="DeviceListResource",
 *     description="Device List Resource model",
 *
 *     @OA\Xml(
 *         name="DeviceListResource"
 *     )
 * )
 */
class DeviceListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Device\Http\Resources\Device\DeviceResource[]
     */
    public array $data = [];
}
