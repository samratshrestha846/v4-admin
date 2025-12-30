<?php

namespace Modules\Auth\Services\RequestServices;

use App\Services\RequestServices\BaseRequestService;
use Modules\Auth\Http\Resources\PermissionResource;
use Modules\Auth\Repositories\Permission\PermissionRepositoryInterface;

class PermissionRequestService extends BaseRequestService
{
    public function __construct(private PermissionRepositoryInterface $repository)
    {
        $this->jsonResource = new PermissionResource([]);
    }

    public function getList()
    {
        $collection = PermissionResource::collection($this->repository->getAll());
        $groupedByPlatform = $collection->groupBy(['platform', 'module', 'feature']);

        return $groupedByPlatform;
    }
}
