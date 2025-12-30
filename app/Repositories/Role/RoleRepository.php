<?php

namespace App\Repositories\Role;

use App\Constants\RoleConstants;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

/**
 * @RoleRepository
 */
class RoleRepository extends BaseRepository
{
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Builder[]|Collection
     */
    public function getAllRoles(Request $request)
    {
        $model = $this->model->newQuery()->select('id', 'name');
        if (! $request->has('type') &&
            Auth::user()->hasRole(RoleConstants::ROLE_SUPER_ADMIN)) {
            $model = $model->with([
                'permissions' => function ($query) {
                    $query->select('id', 'name');
                },
            ]);
        }

        return $model->orderBy('name')->get();
    }

    public function getRoleByName(string $name): Role
    {
        return $this->model->where('name', $name)->first();
    }
}
