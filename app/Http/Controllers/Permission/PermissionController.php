<?php

namespace App\Http\Controllers\Permission;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Permission\ExplicitPermissionRequest;
use App\Repositories\Permission\PermissionRepository;
use Deprecated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @RoleController
 */
class PermissionController extends Controller
{
    use ResponseHelper;

    public function __construct(protected PermissionRepository $permissionRepository) {}

    /**
     * Get Permissions
     *
     * @OA\Get (
     *     path="/api/permissions/depreciated",
     *     tags={"Roles"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    // added /depreciated in url
    #[Deprecated]
    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->permissionRepository->getAllPermissions($request));
    }

    public function assignExplicitPermission(ExplicitPermissionRequest $request): JsonResponse
    {
        $this->permissionRepository->assignExplicitPermission((int) $request->input('user_id'), $request->input('permission_ids'));

        return $this->responseOk([]);
    }
}
