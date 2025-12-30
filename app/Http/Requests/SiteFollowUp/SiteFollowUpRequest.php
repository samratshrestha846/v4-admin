<?php

namespace App\Http\Requests\SiteFollowUp;

use App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Site\Models\SiteFollowUp;

/**
 * @SiteFollowUpRequest
 *
 * @OA\Schema(
 *     description="Site Follow Up Create Request",
 *     title="Site Follow Up Create Request",
 *     schema="SiteFollowUpRequest",
 *
 *     @OA\Xml(
 *         name="SiteFollowUpRequest"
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
class SiteFollowUpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            SiteFollowUpColumnConstant::SITE_ID => ['required', 'integer', 'exists:sites,id'],
            SiteFollowUpColumnConstant::SITE_CLASS => ['required', 'string'],
            SiteFollowUpColumnConstant::RUNOUT_DAYS_CALCULATED => ['required', 'integer'],
            SiteFollowUpColumnConstant::GENERAL_NOTE => ['nullable', 'string'],
            SiteFollowUpColumnConstant::RAINGAUZE_NOTE => ['nullable', 'string'],
            SiteFollowUpColumnConstant::REVIEW_NOTE => ['nullable', 'string'],
            SiteFollowUpColumnConstant::STATUS => ['required', 'string', Rule::in([SiteFollowUp::STATUS_TO_DO, SiteFollowUp::STATUS_COMPLETED])],
            SiteFollowUpColumnConstant::LAST_FILL_DETECTED => ['nullable', 'date'],
        ];
    }
}
