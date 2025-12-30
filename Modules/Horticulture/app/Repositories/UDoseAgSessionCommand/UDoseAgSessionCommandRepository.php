<?php

namespace Modules\Horticulture\Repositories\UDoseAgSessionCommand;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\UDoseAgSessionCommand;

class UDoseAgSessionCommandRepository extends BaseDBRepository implements UDoseAgSessionCommandRepositoryInterface
{
    protected function model(): UDoseAgSessionCommand
    {
        return new UDoseAgSessionCommand;
    }
}
