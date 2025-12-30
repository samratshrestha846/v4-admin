<?php

namespace App\Repositories\Sale;

use App\Models\Sale;
use App\Repositories\BaseDBRepository;

class SaleRepository extends BaseDBRepository implements SaleRepositoryInterface
{
    protected function model(): Sale
    {
        return new Sale;
    }
}
