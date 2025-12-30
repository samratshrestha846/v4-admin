<?php

namespace Modules\Auth\Repositories\Role;

use App\Models\Spatie\Role;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

class RoleRepository extends BaseDBRepository implements RoleRepositoryInterface
{
    protected function model(): Model
    {
        return new Role;
    }
}
