<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCreditClaim;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditClaimColumnConstant;
use Modules\Note\Models\User;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'CarbonCreditClaimRequest',
        properties: [
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_BY_ID, type: 'int'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_DATE, type: 'string', format: 'date'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON, type: 'number'),
            new OAA\Property(property: CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON, type: 'number'),
        ]
    )
]

class CarbonCreditClaimRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            CarbonCreditClaimColumnConstant::CLAIMED_BY_ID => ['required', Rule::exists(User::class, 'id')],
            CarbonCreditClaimColumnConstant::CLAIMED_DATE => ['required', 'date', 'date_format:Y-m-d'],
            CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON => ['required', 'numeric', 'gt:0'],
            CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function toDto(): CarbonCreditClaimRequestDTO
    {
        return (new CarbonCreditClaimRequestDTO)->fromRequest($this);
    }
}
