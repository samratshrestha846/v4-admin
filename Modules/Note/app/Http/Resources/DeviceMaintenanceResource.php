<?php

namespace Modules\Note\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="Device Maintenance Resource Resource",
 *     title="Device Maintenance Resource Model",
 *     schema="DeviceMaintenanceResource",
 *
 *     @OA\Xml(
 *         name="DeviceMaintenanceResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="site_id", type="number", example=1),
 *     @OA\Property(property="site_name", type="string"),
 *     @OA\Property(property="customer_property_id", type="integer", example="1"),
 *     @OA\Property(property="customer_property_name", type="string", example="Customer name"),
 *     @OA\Property(property="device_id", type="integer", example="1"),
 *     @OA\Property(property="device_serial_number", type="string", example="UT09-980980"),
 *     @OA\Property(property="customer_notes", type="string"),
 *     @OA\Property(property="created_by", type="number", example="1"),
 *     @OA\Property(property="admin_notes", type="string"),
 *     @OA\Property(property="date", type="string", format="date"),
 *
 * )
 */
class DeviceMaintenanceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'site_id' => $this->resource->getAttribute('site_id'),
            'site_name' => $this->resource->getAttribute('site_name'),
            'device_id' => $this->resource->getAttribute('device_id'),
            'customer_property_id' => $this->resource->getAttribute('customer_property_id'),
            'customer_property_name' => $this->resource->getAttribute('customer_property_name'),
            'device_serial_number' => $this->resource->getAttribute('device_serial_number'),
            'created_by_id' => $this->resource->getAttribute('created_by'),
            'date' => $this->resource->getAttribute('date'),
            'customer_notes' => $this->resource->getAttribute('customer_notes'),
            'admin_notes' => $this->resource->getAttribute('admin_notes'),
            'attachments' => $this->resource->getAttribute('attachments'),
            'performer' => $this->resource->getAttribute('createdBy'),
        ];
    }
}
