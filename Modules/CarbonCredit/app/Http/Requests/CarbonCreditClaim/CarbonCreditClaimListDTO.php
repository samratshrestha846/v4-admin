<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCreditClaim;

use App\Constants\Constants;

readonly class CarbonCreditClaimListDTO
{
    public function __construct(
        public ?string $sortBy,
        public ?string $sortOrder = 'ASC',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
