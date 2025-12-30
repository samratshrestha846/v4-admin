<?php

namespace App\Http\Requests\ServiceLog;

use App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteFollowUp;

/**
 * @ServiceLogRequest
 *
 * @OA\Schema (
 *     description="Service Log Request",
 *     title="Service Log Request",
 *     schema="ServiceLogRequest",
 *
 *     @OA\Xml(name="ServiceLogRequest"),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::SITE_ID, type="integer", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::FOLLOW_UP_ID, type="integer", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::USER_ID, type="integer", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::DATE, type="string", format="date", example="2020-01-01"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::ARRIVAL_TIME, type="string",  example="06:00:00"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::DEPARTURE_TIME, type="string", example="17:00:00"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::NOTES, type="string", example="notes"),
 * )
 */
class ServiceLogRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ServiceLogColumnConstant::SITE_ID => ['required', 'integer', Rule::exists(Site::class, 'id')],
            ServiceLogColumnConstant::FOLLOW_UP_ID => ['nullable', 'integer', Rule::exists(SiteFollowUp::class, 'id')],
            ServiceLogColumnConstant::USER_ID => ['required', 'integer', Rule::exists(User::class, 'id')],
            ServiceLogColumnConstant::DATE => 'required|date|before:tomorrow',
            ServiceLogColumnConstant::ARRIVAL_TIME => 'nullable|date_format:H:i:s',
            ServiceLogColumnConstant::DEPARTURE_TIME => 'nullable|date_format:H:i:s',
            ServiceLogColumnConstant::NOTES => 'nullable|string',
        ];
    }
}
