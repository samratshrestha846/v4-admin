<?php

declare(strict_types=1);

namespace App\Http\Controllers\Reports;

use App\Constants\FeedAnalysisConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeedAnalysis\FeedAnalysisRequest;
use App\Http\Requests\FeedAnalysis\FeedAnalysisRequestDTO;
use App\Repositories\Reports\FeedAnalysis\FeedAnalysisInterface;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

/**
 * @FeedAnalysisController
 */
class FeedAnalysisController extends Controller
{
    use ResponseTrait;

    public function __construct(protected FeedAnalysisInterface $feedAnalysis) {}

    /**
     * Show Supplement Feed Analysis
     *
     * @OA\Get (
     *     path="/api/supplement-feed-analysis",
     *     tags={"Supplement Feed Analysis"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="site_id",
     *      description="Enter Site id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="numeric"
     *          ),
     *      ),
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
    public function index(FeedAnalysisRequest $request): JsonResponse
    {
        $requestDTO = (new FeedAnalysisRequestDTO(
            siteId: (int) $request->input('site_id'),
            breakdownAs: (string) $request->input('breakdown_as'),
            breakdownNumber: (int) $request->input('breakdown_number', FeedAnalysisConstants::PER_HEAD_WATER_CONSUMPTION_IN_LITRE),
            duration: (string) $request->input('duration', FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS),
        ));

        return $this->responseOk($this->feedAnalysis->get($requestDTO));
    }
}
