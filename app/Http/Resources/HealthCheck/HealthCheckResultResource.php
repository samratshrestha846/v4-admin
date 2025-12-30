<?php

namespace App\Http\Resources\HealthCheck;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *      description="HealthCheckResultResource",
 *      title="HealthCheckResult model",
 *      schema="HealthCheckResultResource",
 *
 *      @OA\Xml(
 *          name="HealthCheckResources"
 *      ),
 *
 *      @OA\Property (property="id", type="number"),
 *      @OA\Property (property="health_message", type="array", items=@OA\Items(type="string")),
 *      @OA\Property (property="health_status", type="string"),
 *      @OA\Property (property="name", type="string", description="Site Name"),
 *      @OA\Property (property="site_id", type="number"),
 *      @OA\Property (property="created_at", type="string"),
 * )
 * )
 */
class HealthCheckResultResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'health_message' => json_decode($this->resource->getAttribute('health_message'), true),
            'health_status' => $this->resource->getAttribute('health_status'),
            'name' => $this->resource->getAttribute('name'),
            'site_id' => $this->resource->getAttribute('site_id'),
            'created_at' => $this->resource->getAttribute('created_at'),
        ];
    }
}
