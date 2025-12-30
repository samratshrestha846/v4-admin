<?php

namespace App\Http\Requests\Sale;

use App\Constants\Constants;

class SaleListRequestDTO
{
    public function __construct(
        public ?int $customerId,
        public ?int $referrerId,
        public ?string $search,
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
