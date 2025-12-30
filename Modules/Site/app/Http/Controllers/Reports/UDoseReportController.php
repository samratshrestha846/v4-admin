<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers\Reports;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Jobs\UDoseReportExportJob;
use App\Repositories\Reports\UhubReport\UhubReportInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequest;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequestDTO;
use Modules\Site\Services\RequestServices\UdoseReportExportRequestService;
use OpenApi\Annotations as OA;

class UDoseReportController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected UhubReportInterface $uhubReportRepository,
        protected UdoseReportExportRequestService $udoseReportExportRequestService
    ) {}

    /**
     * Start the Udose report processing
     *
     * @OA\Get (
     *     path="/api/reports/udose",
     *     tags={"UDose Report"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *         name="site_id",
     *         description="Site Id",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="int"
     *         ),
     *       ),
     *
     *     @OA\Parameter (
     *         name="customer_id",
     *         description="Customer Id",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="int"
     *         ),
     *       ),
     *
     *     @OA\Parameter (
     *         name="customer_property_id",
     *         description="Customer Property Id",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="int"
     *         ),
     *       ),
     *
     *       @OA\Parameter (
     *         name="supplement_id",
     *         description="Supplement Id",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *       ),
     *
     *       @OA\Parameter (
     *         name="credit_type",
     *         description="Credit Type",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *       ),
     *
     *       @OA\Parameter (
     *         name="columns",
     *         description="Columns",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *       ),
     *
     *       @OA\Parameter (
     *         name="dosing_mode",
     *         description="Dosing Mode",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="int"
     *         ),
     *       ),
     *
     *      @OA\Parameter (
     *        name="start_date",
     *        description="Start Date",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *        name="end_date",
     *        description="Start Date",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent()
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="body", type="object",
     *              @OA\Property(property="export_processing",type="boolean", example="false"),
     *         )
     *
     *      )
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
    public function exportUdoseReport(UdoseReportRequest $request)
    {
        try {
            $requestDTO = (new UdoseReportRequestDTO)->fromRequest($request);
            $date = Carbon::now()->format('Y-m-d');
            $fileName = $date.'_'.Str::random(10).'_udose.xlsx';
            $batch = Bus::batch([
                new UDoseReportExportJob($requestDTO, $fileName),
            ])->dispatch();

            $filesystem = Storage::disk('s3');
            $fileUrl = $filesystem->temporaryUrl($fileName, now()->addMinutes(20));

            return $this->responseOk(['batch_id' => $batch->id, 'file_url' => $fileUrl]);
        } catch (Exception $exception) {
            return $this->responseError((int) $exception->getCode(), $exception->getMessage());
        }
    }

    /**
     * Show Batch Progress Status
     *
     * @OA\Get (
     *     path="/api/batches/{id}/progresses",
     *     tags={"UDose Report"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Batch Id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="string"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent()
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="body", type="object",
     *              @OA\Property(property="export_processing",type="boolean", example="false"),
     *         )
     *
     *      )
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
    public function getExportBatchProgress(Request $request, string $batchId): JsonResponse
    {
        return $this->responseOk(['export_processing' => Bus::findBatch($batchId)->finished()]);
    }
}
