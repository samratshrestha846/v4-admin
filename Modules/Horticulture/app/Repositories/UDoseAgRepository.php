<?php

namespace Modules\Horticulture\Repositories;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\UDoseAg;

/**
 * @UDoseAgRepository
 */
class UDoseAgRepository extends BaseDBRepository implements UDoseAgRepositoryInterface
{
    protected function model(): UDoseAg
    {
        return new UDoseAg;
    }
}
