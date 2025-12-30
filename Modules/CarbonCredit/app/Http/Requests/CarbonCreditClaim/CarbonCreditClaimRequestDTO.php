<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCreditClaim;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Http\Request;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditClaimColumnConstant;

class CarbonCreditClaimRequestDTO implements RequestDTO
{
    public ?int $claimedByID;

    public ?float $claimedMassInTon;

    public ?float $claimedRatePerTon;

    public ?string $claimedDate;

    public function __construct() {}

    public function fromRequest(Request $request): self
    {
        $this->claimedByID = $request->input(CarbonCreditClaimColumnConstant::CLAIMED_BY_ID);
        $this->claimedDate = $request->input(CarbonCreditClaimColumnConstant::CLAIMED_DATE);
        $this->claimedMassInTon = $request->input(CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON);
        $this->claimedRatePerTon = $request->input(CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON);

        return $this;
    }

    public function toArray(): array
    {
        return [
            CarbonCreditClaimColumnConstant::CLAIMED_BY_ID => $this->claimedByID,
            CarbonCreditClaimColumnConstant::CLAIMED_DATE => $this->claimedDate,
            CarbonCreditClaimColumnConstant::CLAIMED_MASS_IN_TON => $this->claimedMassInTon,
            CarbonCreditClaimColumnConstant::CLAIMED_RATE_PER_TON => $this->claimedRatePerTon,
        ];
    }
}
