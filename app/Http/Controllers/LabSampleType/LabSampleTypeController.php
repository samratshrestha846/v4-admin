<?php

namespace App\Http\Controllers\LabSampleType;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Lab\LabSampleTypeRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @LabSampleTypeController
 */
class LabSampleTypeController extends Controller
{
    use ResponseHelper;

    public function __construct(protected LabSampleTypeRequestService $labSampleTypeRequestService) {}

    /**
     * Show Lab Sample Type Details
     *
     * @OA\GET(
     *     path="/api/lab-sample-types/{id}",
     *     tags={"Lab Sample Type"},
     *     summary="Get Lab Sample Type Details",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     description="Lab Sample Type ID",
     *
     *     @OA\Schema(
     *     type="integer",
     *     format="int64"
     *     )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *        @OA\JsonContent(ref="#/components/schemas/LabSampleTypeResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->labSampleTypeRequestService->getDetail($request, $id));
    }

    /**
     * @LabSampleType
     *
     * @OA\Get (
     *     path="/api/dropdown/lab-sample-types",
     *     tags={"Dropdown"},
     *     summary="Get Lab Sample Type Dropdown",
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleTypeShortResource")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *       description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     * )
     */
    public function dropdown(Request $request): JsonResponse
    {
        return $this->responseOk($this->labSampleTypeRequestService->getDropdown($request));
    }
}
