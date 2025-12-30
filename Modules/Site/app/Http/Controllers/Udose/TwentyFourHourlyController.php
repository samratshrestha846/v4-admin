<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers\Udose;

use App\Http\Controllers\Controller;
use App\Http\Requests\TwentyFourHourly\RainFallRequest;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Site\Http\Responses\UdoseSites\UdoseDailySummaryResource;
use Modules\Site\Repositories\Udose\TwentyFourHourlyRepository;
use Modules\Site\Repositories\Udose\TwentyFourHourlyService;

/**
 * @TwentyFourHourlyController
 */
class TwentyFourHourlyController extends Controller
{
    use ResponseTrait;

    public function __construct(
        protected TwentyFourHourlyRepository $repository,
        protected TwentyFourHourlyService $service
    ) {}

    /**
     * @return JsonResponse
     */
    /**
     * Get Twenty Four Hour Usage
     *
     * @OA\Get (
     *     path="/api/sites/{id}/twenty-four-hour-usage",
     *     tags={"Twenty Four Hour Records"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="start_date",
     *      description="Enter Start Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="end_date",
     *      description="Enter End Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request, $id)
    {
        return $this->responseOk($this->repository->get($request, $id));
    }

    /**
     * Get Twenty Four Hour Usage
     *
     * @OA\Get (
     *     path="/api/udose-sites/{id}/twenty-four-hour-usage",
     *     tags={"Twenty Four Hour Records"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="start_date",
     *      description="Enter Start Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="end_date",
     *      description="Enter End Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *             @OA\Property (property="status", type="string", description="Status", title="Status"),
     *             @OA\Property (property="message", type="string", description="Message", title="Message"),
     *             @OA\Property (property="data", type="array", @OA\Items(type="object"))
     *         )
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function getAllBySiteId(Request $request, $siteId): JsonResponse
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);

        return $this->responseOk($this->service->getAllBySiteId($siteId, $dateFrom, $dateTo));
    }

    /**
     * Get Twenty Four Hour Rainfall
     *
     * @OA\Get (
     *     path="/api/sites/{id}/rainfall",
     *     tags={"Twenty Four Hour Records"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="date_from",
     *      description="Enter Date from",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="date_to",
     *      description="Enter Date to",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function rainfall(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->repository->getRainfall($request, $id));
    }

    /**
     * Get Twenty Four Hour Rainfall
     *
     * @OA\Get (
     *     path="/api/udose-sites/{id}/rainfall",
     *     tags={"Twenty Four Hour Records"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="date_from",
     *      description="Enter Date from",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="date_to",
     *      description="Enter Date to",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function rainFallBySiteId(Request $request, int $id): JsonResponse
    {
        [$dateTo, $dateFrom] = get_date_from_request($request, 15);

        return $this->responseOk($this->service->getRainFallBySiteId($id, $dateFrom, $dateTo));
    }

    /**
     * Get Daily Summary
     *
     * @OA\Get (
     *     path="/api/udose-sites/{udoseId}/daily-summary",
     *     tags={"Twenty Four Hour Records"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="udoseId",
     *     in="path",
     *     description="ID of a udose",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="start_date",
     *      description="Enter Start Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="end_date",
     *      description="Enter End Date",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date",
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function dailySummary(Request $request, $udoseId)
    {
        return UdoseDailySummaryResource::collection($this->service->getDailySummary($request, $udoseId));
    }

    public function rainFallByCustomerPropertyId(RainFallRequest $request, $customerPropertyId)
    {
        $asOfDateFrom = $request->input('as_of_date_from');
        $asOfDateTo = $request->input('as_of_date_to');

        return $this->responseOk(
            [
                'type' => 'FeatureCollection',
                'name' => 'rainfall_temporal',
                'crs' => ['type' => 'name', 'properties' => ['name' => 'urn:ogc:def:crs:OGC:1.3:CRS84']],
                'features' => $this->service->getRainFallByCustomerId($customerPropertyId, $asOfDateFrom, $asOfDateTo),
            ]
        );
    }
}
