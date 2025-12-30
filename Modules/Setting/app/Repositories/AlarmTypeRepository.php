<?php

declare(strict_types=1);

namespace Modules\Setting\Repositories;

use App\Repositories\BaseDBRepository;
use Modules\Setting\Models\AlarmType;

class AlarmTypeRepository extends BaseDBRepository implements AlarmTypeRepositoryInterface
{
    protected AlarmType $model;

    public function model(): AlarmType
    {
        return new AlarmType;
    }
}
