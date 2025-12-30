<?php

namespace App\Http\Requests\Referrer;

use App\Constants\Constants;

class ReferrerContractListRequestDTO
{
    public function __construct(
        public ?int $referrerId = null,
        public $effectiveDateFrom = null,
        public $effectiveDateTo = null,
        public $expiryDateFrom = null,
        public $expiryDateTo = null,
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
