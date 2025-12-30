<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Repositories;

use App\Repositories\BaseDBRepository;
use Closure;
use Modules\CarbonCredit\Models\CarbonCreditClaim;

class CarbonCreditClaimRepository extends BaseDBRepository implements CarbonCreditClaimRepositoryInterface
{
    protected CarbonCreditClaim $model;

    public function getSumOfCarbonClaims(?Closure $callback = null)
    {
        $query = $this->model()->newQuery();
        if ($callback instanceof Closure) {
            $callback($query);
        }

        return $query->sum(CarbonCreditClaim::CLAIMED_MASS_IN_TON);
    }

    public function model(): CarbonCreditClaim
    {
        return new CarbonCreditClaim;
    }
}
