<?php

namespace App\Http\Controllers\CeresTag;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CeresTag\CeresTagObservationRequest;
use App\Http\Requests\CeresTag\CeresTagObservationRequestDTO;
use App\Services\RequestServices\CeresTag\CeresTagPFIDailySummaryRequestService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

/**
 * @CeresTagPFIDailySummaryController
 */
class CeresTagPFIDailySummaryController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CeresTagPFIDailySummaryRequestService $ceresTagPFIDailySummaryRequestService) {}

    public function index(CeresTagObservationRequest $request)
    {
        $this->ceresTagPFIDailySummaryRequestService->getList($request->toDTO());
    }

    /**
     * Show Ceres tag PFI daily summaries by ceres tag id
     *
     * @OA\Get (
     *     path="/api/ceres-tags/{ceres_tag_id}/pfi-daily-summaries",
     *     tags={"CeresTag PFI Daily Summary"},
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
     *      @OA\Parameter(
     *           name="as_of_date_from",
     *           description="Base filter on date range",
     *           in="query",
     *      ),
     *      @OA\Parameter(
     *           name="as_of_date_to",
     *           description="Floor filter on date range",
     *           in="query",
     *      ),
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
     *      @OA\JsonContent(ref="#/components/schemas/CeresTagPFIDailySummaryListResource")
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
    public function listByCeresTagID(CeresTagObservationRequest $request, $ceresTagId): JsonResponse
    {
        return $this->responsePaginate(
            $this->ceresTagPFIDailySummaryRequestService->getListByCeresTagId($request->toDTO(), $ceresTagId)
        );
    }

    /**
     * Show Ceres tag PFI daily summaries by ceres tag id
     *
     * @OA\Get (
     *     path="/api/ceres-tags/{ceres_tag_id}/pfi-daily-summary-histograms",
     *     tags={"CeresTag PFI Daily Summary"},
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
     *       @OA\Parameter(
     *            name="as_of_date_from",
     *            description="Base filter on date range",
     *            in="query",
     *       ),
     *       @OA\Parameter(
     *            name="as_of_date_to",
     *            description="Floor filter on date range",
     *            in="query",
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(properties={
     *
     *           @OA\Property(property="status", type="string", description="Status Code"),
     *           @OA\Property(property="message", type="string", description="Message related to the operation"),
     *           @OA\Property(property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/CeresTagPFIDailySummaryResource")),
     *       })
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
    public function getHistogramByCeresTagId(CeresTagObservationRequest $request, $ceresTagId): JsonResponse
    {
        $observationRequestDTO = (new CeresTagObservationRequestDTO(
            asOfDateFrom: $request->input('as_of_date_from', Carbon::today()->subDays(7)->format('Y-m-d')),
            asOfDateTo: $request->input('as_of_date_to', Carbon::today()->format('Y-m-d')),
            ceresTagId: $request->input('ceres_tag_id')
        ));

        return $this->responseOk(
            $this->ceresTagPFIDailySummaryRequestService->getHistogramByCeresTagId($observationRequestDTO, $ceresTagId)
        );
    }

    /**
     * Show Ceres tag PFI daily summaries by ceres tag id
     *
     * @OA\Get (
     *     path="/api/ceres-tags/{customer_property_id}/herd-pfi-daily-summaries",
     *     tags={"CeresTag PFI Daily Summary"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="customer_property_id",
     *        description="List by Customer property id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *      @OA\Parameter(
     *           name="as_of_date_from",
     *           description="Base filter on date range",
     *           in="query",
     *      ),
     *      @OA\Parameter(
     *           name="as_of_date_to",
     *           description="Floor filter on date range",
     *           in="query",
     *      ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successfull",
     *
     *         @OA\JsonContent(properties={
     *
     *            @OA\Property(property="status", type="string", description="Status Code"),
     *            @OA\Property(property="message", type="string", description="Message related to the operation"),
     *            @OA\Property(property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/CeresTagPFIDailySummaryResource")),
     *       })
     *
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
    public function herdPFIDailySummaryHistogram(CeresTagObservationRequest $request, $customerPropertyId): JsonResponse
    {
        $observationRequestDTO = (new CeresTagObservationRequestDTO(
            asOfDateFrom: $request->input('as_of_date_from', Carbon::today()->subDays(7)->format('Y-m-d')),
            asOfDateTo: $request->input('as_of_date_to', Carbon::today()->format('Y-m-d')),
            ceresTagId: $request->input('ceres_tag_id')
        ));

        return $this->responseOk(
            $this->ceresTagPFIDailySummaryRequestService->getListByCustomerPropertyId($request->toDTO(), $customerPropertyId)
        );
    }
}
