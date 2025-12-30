<?php

namespace App\Swagger\Device;

use App\Swagger\Resources\ListResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceStockResources',
    title: 'DeviceStockResources',
    description: 'Device Stock List Resource model',
    xml: new OA\Xml(name: 'DeviceStockResources')
)]
class DeviceStockResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Device\Http\Resources\Device\DeviceStockResource[]
     */
    public array $data = [];
}
