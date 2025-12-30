<?php

namespace App\Http\Controllers\Optiweigh;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\CustomerOptiweighRequestService;
use App\Services\RequestServices\OptiweighKpiRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class OptiweighController extends Controller
{
    use ResponseHelper;

    public function __construct(protected OptiweighKpiRequestService $optiweighRequestService, protected CustomerOptiweighRequestService $customerOptiweighRequestService) {}

    /**
     * @OA\Get(
     *     path="/api/kpis/optiweighs/{customerPropertyId}/weight-charts",
     *     tags={"Optiweigh"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="customerPropertyId",
     *         description="Customer Property Id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful response",
     *
     *         @OA\JsonContent(ref="#/components/schemas/OptiweighKpiListResource")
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
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     * )
     */
    public function getWeightChartKpis(Request $request, $customerPropertyId): JsonResponse
    {
        return $this->responseOk($this->optiweighRequestService->getWeightChartKpis($request, $customerPropertyId));
    }

    /**
     * @OA\Get(
     *     path="/api/kpis/optiweighs/{customerPropertyId}/weight-distributions",
     *     tags={"Optiweigh"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="customerPropertyId",
     *         description="Customer Property Id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful response",
     *
     *         @OA\JsonContent(ref="#/components/schemas/CustomerOptiweighRecordListResource")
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
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     * )
     */
    public function getWeightDistributionKpis(Request $request, $customerPropertyId): JsonResponse
    {
        return $this->responseOk($this->customerOptiweighRequestService->getWeightDistributionKpis($request, (int) $customerPropertyId));
    }
}
