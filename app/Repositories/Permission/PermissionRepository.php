<?php

namespace App\Repositories\Permission;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Auth\Models\User;
use Spatie\Permission\Models\Permission;

/**
 * @PermissionRepository
 */
class PermissionRepository extends BaseRepository
{
    public function __construct(Permission $model)
    {
        parent::__construct($model);
    }

    public function getAllPermissions(Request $request): Collection
    {
        return $this->model->newQuery()->orderBy('name')->get();
    }

    public function assignExplicitPermission(int $userId, array $permissionIds): void
    {
        $user = User::find($userId);
        $user->syncPermissions($permissionIds);
    }
}
