<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\SiteLocation;

use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;
use Modules\Customer\Http\Responses\Customer\CustomerResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Site Location Resource",
 *      title="Site Location Resource",
 *      schema="SiteLocationResource",
 *
 *      @OA\Xml(
 *          name="SiteLocationResource"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant::SITE_ID, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant::LATITUDE, type="string", example=""),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant::LONGITUDE, type="string", example=""),
 *      @OA\Property (property="updated_at", type="string", format="date"),
 *      @OA\Property (property="performer", ref="#/components/schemas/UserShortResource"),
 *      @OA\Property (property="site", ref="#/components/schemas/SiteShortResource"),
 *      @OA\Property (property="device", ref="#/components/schemas/DeviceShortResources"),
 * )
 */
class SiteLocationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array|Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            SiteLocationColumnConstant::SITE_ID => $this->resource->getAttribute(SiteLocationColumnConstant::SITE_ID),
            SiteLocationColumnConstant::LATITUDE => $this->resource->getAttribute(SiteLocationColumnConstant::LATITUDE),
            SiteLocationColumnConstant::LONGITUDE => $this->resource->getAttribute(
                SiteLocationColumnConstant::LONGITUDE
            ),
            SiteLocationColumnConstant::DEVICE_ID => $this->resource->getAttribute(
                SiteLocationColumnConstant::DEVICE_ID
            ),
            'updated_at' => $this->resource->getAttribute('updated_at'),
            SiteLocationColumnConstant::PERFORMER => $this->resource->getAttribute(SiteLocationColumnConstant::PERFORMER),
            SiteLocationColumnConstant::ACTION => $this->resource->getAttribute(SiteLocationColumnConstant::ACTION),
            'site' => $this->whenLoaded('site') ? SiteShortResource::make($this->resource->site) : null,
            'customer_property' => $this->whenLoaded('site') ? CustomerPropertyResource::make($this->resource->site?->customerProperty) : null,
            'customer' => $this->whenLoaded('site') ? CustomerResource::make($this->resource->site?->customerProperty?->customer) : null,
            'device' => $this->whenLoaded('device') ? DeviceShortResource::make($this->resource->device) : null,
        ];
    }
}
