<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\RunningVolumeRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class RunningVolumeController extends Controller
{
    use ResponseHelper;

    public function __construct(private RunningVolumeRequestService $runningVolumeRequestService) {}

    /**
     * Show UDose Ag Running Volumes by session
     *
     * @OA\Get(
     *     path="/api/udose-ags/{udose_ag_id}/running-volumes/{session_id}",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="udose_ag_id",
     *         in="path",
     *         description="ID of a Udose Ag",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             example=1
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="session_id",
     *         in="path",
     *         description="Session ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             example=1
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/RunningVolumeResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function show(Request $request, int $udoseAgId, int $sessionId): JsonResponse
    {
        return $this->responseOk($this->runningVolumeRequestService->getRunningVolumeMessage($request, $udoseAgId, $sessionId));
    }
}
