<?php

namespace App\Http\Controllers\LabTestResult;

use App\Concerns\Response\ResponseHelper;
use App\Exports\DungLabTestResultExport;
use App\Exports\LabTestResultExport;
use App\Exports\PastureLabTestResultExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabTest\LabTestResultListRequest;
use App\Http\Requests\LabTest\LabTestResultListRequestDTO;
use App\Http\Requests\LabTest\LabTestResultRequest;
use App\Http\Requests\LabTest\LabTestResultRequestDTO;
use App\Services\RequestServices\Lab\LabTestResultRequestService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LabTestResultController extends Controller
{
    use ResponseHelper;

    public function __construct(protected LabTestResultRequestService $labTestResultRequestService) {}

    /**
     * @return mixed
     */

    /**
     * Get Lab Test Results
     *
     * @OA\Get (
     *     path="/api/lab-test-results",
     *     tags={"Lab Test Result"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="lab_sample_id",
     *      description="Enter Lab Sample Id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer"
     *          ),
     *     ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestResult")
     *    ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     )
     * )
     */
    public function index(LabTestResultListRequest $request): JsonResponse
    {
        $labTestResultListRequestDTO = (new LabTestResultListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->labTestResultRequestService->getPaginatedList($labTestResultListRequestDTO));
    }

    /**
     * Store Lab Test Results
     *
     * @OA\POST (
     *     path="/api/lab-test-results",
     *     tags={"Lab Test Result"},
     *     security={{"bearer":{}}},
     *
     * @OA\RequestBody(
     *     request="AddLabTestResult",
     *     description="LabTest object to be stored",
     *     required=true,
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestResult")
     *    ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_CREATED,
     *      description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestResult")
     *    ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     )
     * )
     */
    public function store(LabTestResultRequest $request): JsonResponse
    {
        $labTestResultRequestDTO = (new LabTestResultRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->labTestResultRequestService->create($labTestResultRequestDTO));
    }

    /**
     * Update Lab Test Results
     *
     * @OA\PUT (
     *     path="/api/lab-test-results/{id}",
     *     tags={"Lab Test Result"},
     *     security={{"bearer":{}}},
     *
     * @OA\Parameter (
     *      name="id",
     *      description="Enter Lab Test Result Id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *     ),
     *
     * @OA\RequestBody(
     *     request="AddLabTestResult",
     *     description="LabTestResult object to be updated",
     *     required=true,
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestResult")
     *    ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestResult")
     *    ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     )
     * )
     */
    public function update(LabTestResultRequest $request, $id)
    {
        $labTestResultRequestDTO = (new LabTestResultRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->labTestResultRequestService->update($labTestResultRequestDTO, (int) $id));
    }

    /**
     * Show Lab Test Result Detail
     *
     * @OA\Get (
     *     path="/api/lab-test-results/{id}",
     *     tags={"Lab Test Result"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="Lab Test Results id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/LabTestResult")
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
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    )
     *
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->labTestResultRequestService->getDetail($id));
    }

    /**
     * @ExportLabTestResults
     *
     * @OA\Get(
     *     path="/api/export/lab-test-results",
     *     tags={"Export"},
     *     security={{"bearer":{}}},
     *     description="Export Lab Test Results",
     *
     *     @OA\Parameter(
     *         name="lab_sample_type_id",
     *         description="Enter Lab Sample Type Id",
     *         in="query",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             default=1,
     *             enum={1, 2, 3},
     *             description="Lab Sample Type: 1- Pasture; 2- Dung; 3- Water"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\Attachable()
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
     *     )
     * )
     *
     * @throws Exception
     */
    public function export(Request $request): BinaryFileResponse
    {
        $labSampleTypeId = (int) $request->input('lab_sample_type_id');
        $labSampleQuery = $this->labTestResultRequestService->export($request);

        $export = match ($labSampleTypeId) {
            1 => new PastureLabTestResultExport($labSampleQuery),
            2 => new DungLabTestResultExport($labSampleQuery),
            3 => new LabTestResultExport($labSampleQuery),
            default => throw new Exception('Invalid Lab Sample Type'),
        };

        return Excel::download(
            $export,
            'lab-test-report_'.Carbon::now()->format('Ymd_His').'.xlsx',
            'Xlsx'
        );
    }

    public function updatePatch(Request $request, $id)
    {
        return $this->responseUpdated($this->labTestResultRequestService->publishLabResult($request, $id));
    }
}
