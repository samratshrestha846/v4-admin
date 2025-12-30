<?php

namespace App\Http\Controllers\Role;

use App\Http\Controllers\Controller;
use App\Repositories\Role\RoleRepository;
use App\Traits\ResponseTrait;
use Deprecated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\Http\Requests\Role\RoleRequest;
use Modules\Auth\Http\Requests\Role\RoleRequestDTO;
use Modules\Auth\Services\RequestServices\RoleRequestService;

/**
 * @RoleController
 */
class RoleController extends Controller
{
    use ResponseTrait;

    public function __construct(protected RoleRepository $roleRepository, protected RoleRequestService $requestService) {}

    #[Deprecated]
    public function index(Request $request)
    {
        return $this->responseOk($this->roleRepository->getAllRoles($request));
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $roleRequestDTO = (new RoleRequestDTO)->fromRequest($request);

        return $this->responseOk($this->requestService->create($roleRequestDTO, $request->input('permission_ids')));
    }

    public function update(RoleRequest $request, int $id): JsonResponse
    {
        $roleRequestDTO = (new RoleRequestDTO)->fromRequest($request);

        return $this->responseOk($this->requestService->update($id, $roleRequestDTO, $request->input('permission_ids')));
    }

    public function show(int $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getById($id));
    }
}
