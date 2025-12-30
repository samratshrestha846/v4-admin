<?php

namespace App\Repositories\Payment;

use App\Constants\Constants;
use Closure;
use Illuminate\Pagination\LengthAwarePaginator;

interface PaymentRepositoryInterface
{
    public function getAllByReferrerId(
        int $referrerId,
        int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        ?Closure $closure = null
    ): LengthAwarePaginator;
}
