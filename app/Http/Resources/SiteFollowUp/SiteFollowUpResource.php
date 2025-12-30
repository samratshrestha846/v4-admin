<?php

namespace App\Http\Resources\SiteFollowUp;

use App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @SiteFollowUpResources
 *
 * @OA\Schema(
 *     description="Site Follow Up Resources",
 *     title="Site Follow Up Resources",
 *     schema="SiteFollowUpResources",
 *
 *     @OA\Xml(
 *         name="SiteFollowUpResources"
 *     ),
 *     required={"site_id", "site_class", "runout_days_calculated"},
 *
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::SITE_ID,
 *         type="integer",
 *         example="1"
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::SITE_CLASS,
 *         type="string",
 *         example=""
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::RUNOUT_DAYS_CALCULATED,
 *         type="integer",
 *         example="1"
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::GENERAL_NOTE,
 *         type="string",
 *         example=""
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::RAINGAUZE_NOTE,
 *         type="string",
 *         example=""
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::REVIEW_NOTE,
 *         type="string",
 *         example=""
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::STATUS,
 *         type="string",
 *         example=""
 *     ),
 *     @OA\Property(
 *         property=App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant::LAST_FILL_DETECTED,
 *         type="string",
 *         example=""
 *     )
 * )
 */
class SiteFollowUpResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            SiteFollowUpColumnConstant::SITE_ID => $this->resource->site_id,
            SiteFollowUpColumnConstant::SITE_CLASS => $this->resource->site_class,
            SiteFollowUpColumnConstant::RUNOUT_DAYS_CALCULATED => $this->resource->runout_days_calculated,
            SiteFollowUpColumnConstant::GENERAL_NOTE => $this->resource->general_note,
            SiteFollowUpColumnConstant::RAINGAUZE_NOTE => $this->resource->raingauze_note,
            SiteFollowUpColumnConstant::REVIEW_NOTE => $this->resource->review_note,
            SiteFollowUpColumnConstant::STATUS => $this->resource->status,
            SiteFollowUpColumnConstant::LAST_FILL_DETECTED => $this->resource->last_fill_detected,
        ];
    }
}
