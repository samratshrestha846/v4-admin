<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use OpenApi\Annotations as OA;

/**
 * @SiteResource
 */

/**
 * @OA\Schema (
 *      description="Site Short Resource",
 *      title="Site Short Request",
 *      schema="SiteShortResource",
 *
 *      @OA\Xml(
 *          name="SiteShortResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::SITE_NUMBER, type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_ALARMED, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_RUNNING, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::COMMUNICATED_AT, type="string", format="date")
 * )
 */
class SiteShortResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array|Arrayable|JsonSerializable
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            SiteColumnConstant::NAME => $this->name,
            SiteColumnConstant::SITE_NUMBER => $this->resource->getAttribute('site_number'),
            SiteColumnConstant::IS_ALARMED => $this->is_alarmed,
            SiteColumnConstant::IS_RUNNING => $this->is_running,
            SiteColumnConstant::COMMUNICATED_AT => $this->communicated_at,
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => $this->customer_property_id,
            'device' => DeviceShortResource::make($this->whenLoaded('device')),
        ];
    }
}
