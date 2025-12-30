<?php

namespace Modules\Auth\Services\RequestServices;

use App\Exceptions\CustomException;
use App\Models\Spatie\Role;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Requests\Role\RoleRequestDTO;
use Modules\Auth\Http\Resources\RoleResource;
use Modules\Auth\Repositories\Role\RoleRepositoryInterface;

class RoleRequestService extends BaseRequestService
{
    public function __construct(private readonly RoleRepositoryInterface $repository)
    {
        $this->jsonResource = new RoleResource([]);
    }

    public function getList(?string $platform = null): Collection
    {
        return $this->repository->getAll(function ($query) use ($platform) {
            if ($platform) {
                $query->where('platform', $platform);
            }
        })->groupBy('platform');
    }

    /**
     * @throws CustomException
     */
    public function create(RoleRequestDTO $roleRequestDTO, array $permissionIds = []): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(function () use ($roleRequestDTO, $permissionIds) {
                /** @var Role $role */
                $role = $this->repository->create($roleRequestDTO->toArray());
                $role->permissions()->sync($permissionIds);

                return $role;
            })
        );
    }

    /**
     * @throws CustomException
     */
    public function update(int $roleId, RoleRequestDTO $roleRequestDTO, array $permissionIds = []): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(function () use ($roleRequestDTO, $permissionIds, $roleId) {
                /** @var Role $role */
                $role = $this->repository->update($roleRequestDTO->toArray(), $roleId);
                $role->permissions()->sync($permissionIds);

                return $role;
            })
        );
    }

    public function getById(int $roleId): Model|JsonResource
    {
        return $this->toJsonResource($this->repository->getById($roleId));
    }
}
