<?php

namespace App\Http\Controllers\CeresTag;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\CeresTag\CeresTagAlertRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @CeresTagAlertController
 */
class CeresTagAlertController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CeresTagAlertRequestService $ceresTagAlertRequestService) {}

    /**
     * Show Ceres tag alert List by ceres tag id
     *
     * @OA\Get (
     *     path="/api/ceres-tags/{ceres_tag_id}/alerts",
     *     tags={"CeresTag Alert"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="ceres_tag_id",
     *        description="List by ceres tag id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="as_of_date_from",
     *      description="Alert time stamp",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
     *          format="date"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="as_of_date_to",
     *      description="Alert time stamp",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
     *          format="date"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="page",
     *      description="Page Number",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="page_size",
     *      description="Per Size",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *         ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/CeresTagAlertListResource")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function ceresTagByCustomerId(Request $request, $ceresTagId): JsonResponse
    {
        return $this->responsePaginate($this->ceresTagAlertRequestService->getListByCeresTagId($ceresTagId, $request->input('as_of_date_from'), $request->input('as_of_date_to')));
    }
}
