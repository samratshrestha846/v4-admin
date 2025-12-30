<?php

namespace App\Http\Resources\HealthCheck;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *      description="HealthCheckSettingResource",
 *      title="HealthCheckSettingResource model",
 *      schema="HealthCheckSettingResource",
 *
 *      @OA\Xml(
 *          name="HealthCheckResources"
 *      ),
 *
 *      @OA\Property (property="id", type="number"),
 *      @OA\Property (property="checking_enabled", type="boolean"),
 *      @OA\Property (property="site_id", type="number"),
 *      @OA\Property (property="created_at", type="string"),
 *      @OA\Property (property="updated_at", type="string"),
 *      @OA\Property (property="configuration", type="object", ref="#/components/schemas/HealthCheckConfigurationResource"),
 * )
 */
class HealthCheckSettingResource extends JsonResource {}
