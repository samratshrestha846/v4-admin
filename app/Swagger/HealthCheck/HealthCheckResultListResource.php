<?php

namespace App\Swagger\HealthCheck;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="HealthCheckResultListResource",
 *     description="Health Check Result List Resource List Resource model",
 *
 *     @OA\Xml(
 *         name="HealthCheckResultListResource"
 *     )
 * )
 */
class HealthCheckResultListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\HealthCheck\HealthCheckResultResource[]
     */
    public array $body = [];
}
