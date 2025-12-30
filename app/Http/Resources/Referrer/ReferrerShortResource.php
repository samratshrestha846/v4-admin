<?php

namespace App\Http\Resources\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @OA\Schema (
 *      description="Referrer short Resource",
 *      title="Referrer short Resource",
 *      schema="ReferrerShortResource",
 *
 *      @OA\Xml(
 *          name="ReferrerShortResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int", format="int64"),
 *      @OA\Property (property="first_name", type="string"),
 *      @OA\Property (property="last_name", type="string"),
 *      @OA\Property (property="email", type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::ADDRESS, type="string",  format="int64"),
 * )
 */
class ReferrerShortResource extends JsonResource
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
            'id' => $this->resource->getAttribute('id'),
            'first_name' => $this->resource->getAttribute('user')->first_name,
            'last_name' => $this->resource->getAttribute('user')->last_name,
            'email' => $this->resource->getAttribute('user')->email,
            ReferrerColumnConstant::ADDRESS => $this->resource->getAttribute(ReferrerColumnConstant::ADDRESS),
        ];
    }
}
