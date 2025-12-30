<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\ArmedMessage\ArmedMessageListRequest;
use Modules\Horticulture\Http\Requests\ArmedMessage\ArmedMessageListRequestDTO;
use Modules\Horticulture\Services\ArmedMessageRequestService;
use OpenApi\Annotations as OA;

class ArmedMessageController extends Controller
{
    use ResponseHelper;

    public function __construct(protected ArmedMessageRequestService $requestService) {}

    public function index(ArmedMessageListRequest $request, int $udoseAgId): JsonResponse
    {
        $requestDto = (new ArmedMessageListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->requestService->getAllArmedMessages($requestDto, $udoseAgId));
    }

    /**
     * Show UDose Ag Armed Messages by session
     *
     * @OA\Get(
     *     path="/api/udose-ags/{udose_ag_id}/armed-messages/{session_id}",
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
     *         @OA\JsonContent(ref="#/components/schemas/ArmedMessageResource")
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
        return $this->responseOk($this->requestService->getArmedMessage($udoseAgId, $sessionId));
    }
}
