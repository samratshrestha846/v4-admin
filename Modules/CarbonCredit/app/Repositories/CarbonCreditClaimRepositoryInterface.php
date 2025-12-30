<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Repositories;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;

interface CarbonCreditClaimRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getSumOfCarbonClaims(?Closure $callback = null);
}
