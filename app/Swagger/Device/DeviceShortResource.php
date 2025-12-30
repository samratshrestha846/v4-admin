<?php

namespace App\Swagger\Device;

use App\Swagger\Resources\ListResource;

/**
 * @OA\Schema(
 *     title="DeviceShortResources",
 *     description="Device Short Resource model",
 *
 *     @OA\Xml(
 *         name="DeviceShortResources"
 *     )
 * )
 */
class DeviceShortResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Device\Http\Resources\Device\DeviceShortResource[]
     */
    public array $data = [];
}
