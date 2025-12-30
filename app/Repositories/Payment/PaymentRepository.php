<?php

namespace App\Repositories\Payment;

use App\Constants\Constants;
use App\Models\Payment;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Pagination\LengthAwarePaginator;

class PaymentRepository extends BaseDBRepository implements PaymentRepositoryInterface
{
    public function getAllByReferrerId(
        int $referrerId,
        int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        ?Closure $closure = null
    ): LengthAwarePaginator {
        $query = $this->model()->newQuery()->where('referrer_id', $referrerId);

        if ($closure) {
            $closure($query);
        }

        return $query->paginate($pageSize);
    }

    protected function model(): Payment
    {
        return new Payment;
    }
}
