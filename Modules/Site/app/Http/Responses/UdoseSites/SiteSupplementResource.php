<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;
use OpenApi\Annotations as OA;

/**
 * @SiteResource
 */

/**
 * @OA\Schema (
 *      description="SiteSupplementResource",
 *      title="SiteSupplementResource",
 *      schema="SiteSupplementResource",
 *
 *      @OA\Xml(
 *          name="SiteSupplementResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant::SUPPLEMENT_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant::MESSAGE_DATE, type="int", format="int64"),
 * )
 */
class SiteSupplementResource extends JsonResource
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
            SiteSupplementColumnConstant::ID => $this->resource->getAttribute(SiteSupplementColumnConstant::ID),
            SiteSupplementColumnConstant::SUPPLEMENT_ID => $this->resource->getAttribute(SiteSupplementColumnConstant::SUPPLEMENT_ID),
            SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG => $this->resource->getAttribute(SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG),
            SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME => $this->resource->getAttribute(SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME),
            SiteSupplementColumnConstant::MESSAGE_DATE => $this->resource->getAttribute(SiteSupplementColumnConstant::MESSAGE_DATE),
            'nutrients' => $this->whenLoaded('nutrients') ? $this->resource->nutrients : [],

        ];
    }
}
