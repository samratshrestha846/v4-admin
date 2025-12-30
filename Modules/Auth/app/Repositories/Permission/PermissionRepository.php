<?php

namespace Modules\Auth\Repositories\Permission;

use App\Models\Spatie\Permission;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

class PermissionRepository extends BaseDBRepository implements PermissionRepositoryInterface
{
    protected function model(): Model
    {
        return new Permission;
    }
}
