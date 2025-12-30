<?php

namespace Modules\Note\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="Supplement Refill Resource Resource",
 *     title="Supplement Refill Resource Model",
 *     schema="SupplementRefillResource",
 *
 *     @OA\Xml(
 *         name="SupplementRefillResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="supplement_id", type="number", example=1),
 *     @OA\Property(property="supplement", type="object"),
 *     @OA\Property(property="qty", type="number", example="12.09"),
 *     @OA\Property(property="supplement_manufacture_id", type="number", example=1),
 *     @OA\Property(property="stock_location", type="sttring"),
 *     @OA\Property(property="to_location", type="string", example=""),
 *     @OA\Property(property="site_id", type="number", example="1"),
 *     @OA\Property(property="created_by", type="number", example="1"),
 *     @OA\Property(property="updated_by", type="number", example="1"),
 *     @OA\Property(property="date", type="number", example="1"),
 *     @OA\Property(property="customer_notes", type="string", example="Customer notes"),
 *     @OA\Property(property="storage_tank_id", type="number", example=1.0),
 *     @OA\Property(property="storage_tank", type="object"),
 *     @OA\Property(property="site", type="object"),
 *     @OA\Property(property="admin_notes", type="string", example="Admin Notes"),
 *
 * )
 */
class SupplementRefillResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'supplement_id' => $this->resource->getAttribute('supplement_id'),
            'supplement' => $this->whenLoaded('supplement') ? $this->supplement : null,
            'qty' => $this->resource->getAttribute('qty'),
            'supplement_manufacture_id' => $this->whenLoaded('supplement_manufacture_id') ? $this->supplementManufacture : null,
            'stock_location' => $this->resource->getAttribute('stock_location'),
            'to_location' => $this->resource->getAttribute('to_location'),
            'site_id' => $this->resource->getAttribute('site_id'),
            'created_by' => $this->resource->getAttribute('created_by'),
            'updated_by' => $this->resource->getAttribute('updated_by'),
            'date' => $this->resource->getAttribute('date'),
            'customer_notes' => $this->resource->getAttribute('customer_notes'),
            'storage_tank_id' => $this->resource->getAttribute('storage_tank_id'),
            'storage_tank' => $this->whenLoaded('storageTank') ? $this->storageTank : null,
            'site' => SiteShortResource::make($this->resource->getAttribute('site')),
            'customer_property' => CustomerPropertyShortResource::make($this->resource->getAttribute('site')?->customerProperty),
            'admin_notes' => $this->resource->getAttribute('admin_notes'),
            'performer' => $this->resource->getAttribute('createdBy'),
        ];
    }
}
