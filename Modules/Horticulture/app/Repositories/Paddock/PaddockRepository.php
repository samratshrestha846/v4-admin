<?php

namespace Modules\Horticulture\Repositories\Paddock;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\Paddock;

class PaddockRepository extends BaseDBRepository implements PaddockRepositoryInterface
{
    protected function model(): Paddock
    {
        return new Paddock;
    }
}
