<?php

namespace App\Http\Controllers\CeresTag;

use App\AppConstants;
use App\AwsWrapper;
use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CeresTag\CeresTagAlertWebhookRequestDTO;
use App\Http\Requests\CeresTag\PFIDailySummary\CeresTagPFIDailySummaryRequest;
use App\Http\Requests\CeresTag\PFIDailySummary\CeresTagPFIDailySummaryRequestDTO;
use App\Models\ErrorLog;
use App\Services\RequestServices\CeresTag\CeresTagAlertRequestService;
use App\Services\RequestServices\CeresTag\CeresTagPFIDailySummaryRequestService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use OpenApi\Annotations as OA;

/**
 * @CeresTagWebhookController
 */
class CeresTagWebhookController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected CeresTagAlertRequestService $ceresTagAlertRequestService,
        protected CeresTagPFIDailySummaryRequestService $ceresTagPFIDailySummaryRequestService,
    ) {}

    public function alertWebhook(Request $request): JsonResponse
    {
        //        try {
        $ceresTagAlertData = (new CeresTagAlertWebhookRequestDTO)->fromRequest($request);
        ErrorLog::query()->create([
            'error' => 'Received cerestag webhook alert: '.json_encode($ceresTagAlertData),
        ]);
        $this->ceresTagAlertRequestService->create($ceresTagAlertData);

        //        } catch (Exception $exception) {
        //            return $this->responseServerError();
        //        }
        // TODO: Notify customer about the alert
        return $this->responseOk(['success' => true]);
    }

    /**
     * Create Animal PFI-Daily Summary
     *
     * @OA\Post (
     *     path="/api/animal-observations/pfi-daily-summaries",
     *     tags={"CeresTag Webhook"},
     *     security={{"bearer":{}}},
     *
     *      @OA\RequestBody(
     *         request="AddCustomer",
     *         description="Customer object to be stored",
     *
     *         @OA\JsonContent(ref="#/components/schemas/CeresTagPFIDailySummaryRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/CeresTagPFIDailySummaryResource")
     *      )
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Unauthorized Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *      description="Validation failed, unprocessable entity",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *    ),
     * )
     */
    public function pastureFeedIntakeWebhook(CeresTagPFIDailySummaryRequest $ceresTagPFIDailySummaryRequest): void
    {
        $requestDTO = (new CeresTagPFIDailySummaryRequestDTO)->fromRequest($ceresTagPFIDailySummaryRequest);
        $this->ceresTagPFIDailySummaryRequestService->create($requestDTO);
    }

    public function historyWebhook(Request $request): JsonResponse
    {
        $historyQueryId = $request->input('Data') ? $request->input('Data')['HistoryQueryId'] : null;
        if ($historyQueryId) {
            $awsWrapper = App::make(AwsWrapper::class);
            $awsWrapper->push(AppConstants::TASK_FETCH_CERES_TAG_HISTORY_BY_HISTORY_QUERY_ID, ['historyQueryId' => $historyQueryId]);
        }

        return $this->responseOk([], 'History Query Id has been saved successfully!!');
    }
}
