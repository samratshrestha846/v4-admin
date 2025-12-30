<?php

namespace App\Http\Resources\HealthCheck;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *      description="HealthCheckConfigurationResource",
 *      title="HealthCheckConfigurationResource model",
 *      schema="HealthCheckConfigurationResource",
 *
 *      @OA\Xml(
 *          name="HealthCheckResources"
 *      ),
 *
 *      @OA\Property (property="max_water_flow_limit", type="number"),
 *      @OA\Property (property="max_water_flow_limit_hrs", type="number"),
 *      @OA\Property (property="tank_level", type="boolean"),
 *      @OA\Property (property="tank_level_threshold", type="number"),
 *      @OA\Property (property="water_flow", type="boolean"),
 *      @OA\Property (property="water_flow_threshold_hours", type="number"),
 *     @OA\Property (property="water_leak", type="boolean"),
 * )
 */
class HealthCheckConfigurationResource extends JsonResource {}
