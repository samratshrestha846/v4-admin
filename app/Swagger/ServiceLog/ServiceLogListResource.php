<?php

namespace App\Swagger\ServiceLog;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="ServiceLogListResource",
 *     description="Service Log List Resource model",
 *
 *     @OA\Xml(
 *     name="ServiceLogListResource"
 *   )
 * )
 */
class ServiceLogListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\ServiceLog\ServiceLogResource[]
     */
    public array $data = [];
}
