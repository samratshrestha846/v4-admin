<?php

namespace Modules\Setting\Http\Requests\UdoseStopReason;

use App\Constants\DBTables;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Setting\Enums\UdoseStopReasonStatus;
use Modules\Setting\Models\Concerns\ColumnConstants\UdoseStopReasonColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'UdoseStopReasonRequest',
        properties: [
            new OAA\Property(property: UdoseStopReasonColumnConstant::SITE_ID, type: 'int'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::REASON, type: 'string'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::NOTES, type: 'string'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::STATUS, type: 'string'),
        ]
    )
]
class UdoseStopReasonRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            UdoseStopReasonColumnConstant::SITE_ID => ['required', Rule::exists(DBTables::SITES, 'id')],
            UdoseStopReasonColumnConstant::STATUS => ['required', 'integer', Rule::in(UdoseStopReasonStatus::values()->toArray())],
            UdoseStopReasonColumnConstant::REASON => ['nullable', 'string'],
            UdoseStopReasonColumnConstant::NOTES => ['nullable', 'string'],
        ];
    }

    public function toDTO(): UdoseStopReasonRequestDTO
    {
        return (new UdoseStopReasonRequestDTO)->fromRequest($this);
    }
}
