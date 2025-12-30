<?php

declare(strict_types=1);

namespace Modules\Customer\Repositories\CreditAccount;

use App\Repositories\BaseDBRepository;
use Modules\Customer\Models\CreditAccount;

class CreditAccountRepository extends BaseDBRepository implements CreditAccountRepositoryInterface
{
    protected function model(): CreditAccount
    {
        return new CreditAccount;
    }
}
