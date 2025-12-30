<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\UdoseAgSessionSummaryRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UdoseAgSessionSummaryListRequest;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UdoseAgSessionSummaryListRequestDTO;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UDoseAgSessionSummaryRequest;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UDoseAgSessionSummaryUpdateRequestDTO;
use OpenApi\Annotations as OA;

/**
 * @UdoseAgSessionController
 */
class UdoseAgSessionSummaryController extends Controller
{
    use ResponseHelper;

    public function __construct(protected UdoseAgSessionSummaryRequestService $requestService) {}

    /**
     * Show uDOSE AG Session Summary List
     *
     * @OA\Get(
     *     path="/api/udose-ags/{udose_ag_id}/udose-ag-session-summaries",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="udose_ag_id",
     *         description="Udose ag ID",
     *         in="path",
     *
     *         @OA\Schema(
     *             type="integer",
     *             example="1"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="from_date",
     *         description="Session from start date",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string",
     *         ),
     *     ),
     *
     *      @OA\Parameter(
     *         name="to_date",
     *         description="Session to start date",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string",
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UdoseAgSessionSummaryListResource")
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
    public function index(UdoseAgSessionSummaryListRequest $request, int $udoseAgId)
    {
        $requestDTO = (new UdoseAgSessionSummaryListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->requestService->getAllUdoseAgSessionSummary($requestDTO, $udoseAgId));
    }

    /**
     * Show uDOSE AG Session Summary Detail
     *
     * @OA\Get(
     *     path="/api/udose-ag-session-summaries/{session_summary_id}",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter(
     *         name="session_summary_id",
     *         description="ID of a session summary",
     *         in="path",
     *
     *         @OA\Schema(
     *             type="integer",
     *             example="1"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UdoseAgSessionSummaryResource")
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
    public function show(Request $request, int $sessionSummaryId): JsonResponse
    {
        return $this->responseOk($this->requestService->detail($sessionSummaryId));
    }

    /**
     * Update uDOSE AG Session Summary
     *
     * @OA\Put(
     *     path="/api/udose-ag-session-summaries/{session_summary_id}",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter(
     *         name="session_summary_id",
     *         description="ID of a session summary",
     *         in="path",
     *
     *         @OA\Schema(
     *             type="integer",
     *             example="1"
     *         ),
     *     ),
     *
     *     @OA\RequestBody (
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/UDoseAgSessionSummaryRequest")
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UDoseAgSessionSummaryRequest")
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
    public function update(UDoseAgSessionSummaryRequest $request, int $sessionSummaryId): JsonResponse
    {
        $requestDTO = (new UDoseAgSessionSummaryUpdateRequestDTO)->fromRequest($request);

        return $this->responseOk($this->requestService->update($sessionSummaryId, $requestDTO), 'Udose Ag Session Summary has been updated successfully.');
    }

    /**
     * @OA\Get(
     *     path="/api/udose-ag-session-summaries/{session_summary_id}/fertilizer-analysis",
     *     summary="Get Fertilizer Breakdown Information",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="session_summary_id",
     *         description="ID of a session summary",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             example="1"),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Operation Successful",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Operation Successful"),
     *             @OA\Property(property="body", type="object",
     *                 @OA\Property(property="fertilizer_name", type="string", example="Calcuim Nitrate N:15 P:19"),
     *                 @OA\Property(property="fertiliser_flow", type="number", example=2000),
     *                 @OA\Property(property="fertilizer_in_grams", type="number", example=1351351.351),
     *                 @OA\Property(property="fertilizer_composition", type="object",
     *                     @OA\Property(property="nitrogen", type="number", example=202702.703),
     *                     @OA\Property(property="phosphorus", type="number", example=256756.757)
     *                 ),
     *                 @OA\Property(property="hectare", type="object",
     *                     @OA\Property(property="hectare", type="number", example=1500),
     *                     @OA\Property(property="fertilizer_per_hectare", type="number", example=13513.514),
     *                     @OA\Property(property="breakdown", type="object",
     *                         @OA\Property(property="nitrogen", type="number", example=2027.027),
     *                         @OA\Property(property="phosphorus", type="number", example=2567.568)
     *                     )
     *                 ),
     *                 @OA\Property(property="plant", type="object",
     *                     @OA\Property(property="no_of_plants", type="number", example=25000),
     *                     @OA\Property(property="fertilizer_per_plant", type="number", example=900.901),
     *                     @OA\Property(property="breakdown", type="object",
     *                         @OA\Property(property="nitrogen", type="number", example=135.135),
     *                         @OA\Property(property="phosphorus", type="number", example=171.171)
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function fertilizerAnalysis(Request $request, int $sessionSummaryId): JsonResponse
    {
        return $this->responseOk($this->requestService->fertilizerAnalysis($request, $sessionSummaryId));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-ags/latest/session-summaries",
     *     summary="Get latest five session summaries",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Operation Successful",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Operation Successful"),
     *             @OA\Property(property="body", type="array", items= @OA\Items(ref="#/components/schemas/UdoseAgSessionSummaryResource"))
     *         )
     *     )
     * )
     */
    public function latestUDoseAgSummary(): JsonResponse
    {
        return $this->responseOk($this->requestService->latestUDoseAgSummary());
    }

    public function siteLocations()
    {
        return $this->responseOk($this->requestService->siteLocations());
    }
}
