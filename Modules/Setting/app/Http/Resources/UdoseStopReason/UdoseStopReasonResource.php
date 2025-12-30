<?php

namespace Modules\Setting\Http\Resources\UdoseStopReason;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\Models\Concerns\ColumnConstants\UdoseStopReasonColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'UdoseStopReasonResource',
        properties: [
            new OAA\Property(property: UdoseStopReasonColumnConstant::ID, type: 'int'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::SITE_ID, type: 'int'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::USER_ID, type: 'int'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::REASON, type: 'string'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::NOTES, type: 'string'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::STATUS, type: 'string'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::COMMAND_SENT_AT, type: 'datetime'),
            new OAA\Property(property: UdoseStopReasonColumnConstant::ACKNOWLEDGE_AT, type: 'datetime'),
        ]
    )
]
class UdoseStopReasonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            UdoseStopReasonColumnConstant::ID => $this->resource->getAttribute(UdoseStopReasonColumnConstant::ID),
            UdoseStopReasonColumnConstant::SITE_ID => $this->resource->getAttribute(UdoseStopReasonColumnConstant::SITE_ID),
            UdoseStopReasonColumnConstant::USER_ID => $this->resource->getAttribute(UdoseStopReasonColumnConstant::USER_ID),
            UdoseStopReasonColumnConstant::REASON => $this->resource->getAttribute(UdoseStopReasonColumnConstant::REASON),
            UdoseStopReasonColumnConstant::NOTES => $this->resource->getAttribute(UdoseStopReasonColumnConstant::NOTES),
            UdoseStopReasonColumnConstant::STATUS => $this->resource->getAttribute(UdoseStopReasonColumnConstant::STATUS)->name(),
            UdoseStopReasonColumnConstant::COMMAND_SENT_AT => $this->resource->getAttribute(UdoseStopReasonColumnConstant::COMMAND_SENT_AT),
            UdoseStopReasonColumnConstant::ACKNOWLEDGE_AT => $this->resource->getAttribute(UdoseStopReasonColumnConstant::ACKNOWLEDGE_AT),
            'created_at' => $this->resource->getAttribute('created_at'),
            'performed_by' => $this->whenLoaded('user'),
        ];
    }
}
