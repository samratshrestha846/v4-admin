<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCreditClaim;

use Illuminate\Foundation\Http\FormRequest;

class CarbonCreditClaimListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
        ];
    }

    public function toDto(): CarbonCreditClaimListDTO
    {
        return new CarbonCreditClaimListDTO(
            sortBy: $this->input('sort_by'),
            sortOrder: $this->input('sorting_order')
        );
    }
}
