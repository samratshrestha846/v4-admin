<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Resources\CarbonCreditClaim;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditClaimColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'AlarmTypeResource',
        properties: [
            new OAA\Property(property: CarbonCreditClaimColumnConstant::ID, type: 'int'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_BY_ID, type: 'integer'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_DATE, type: 'string', format: 'date'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON, type: 'float'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON, type: 'float'),
            new OAA\Property(property: 'claimed_by', type: 'object'),
        ]
    )
]
class CarbonCreditClaimResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            CarbonCreditClaimColumnConstant::ID => $this->resource->getAttribute(CarbonCreditClaimColumnConstant::ID),
            CarbonCreditClaimColumnConstant::CLAIMED_BY_ID => $this->resource->getAttribute(CarbonCreditClaimColumnConstant::CLAIMED_BY_ID),
            CarbonCreditClaimColumnConstant::CLAIMED_DATE => $this->resource->getAttribute(CarbonCreditClaimColumnConstant::CLAIMED_DATE),
            CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON => $this->resource->getAttribute(CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON),
            CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON => $this->resource->getAttribute(CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON),
            'claimed_by' => $this->resource->getAttribute('claimedBy'),
        ];
    }
}
