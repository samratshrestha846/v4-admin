<?php

namespace App\Http\Controllers\LabReport;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabReport\LabReportImportRequest;
use App\Http\Requests\LabReport\LabReportImportRequestDTO;
use App\Services\RequestServices\LabReport\LabReportRequestService;
use Illuminate\Http\JsonResponse;

class LabReportImportController extends Controller
{
    use ResponseHelper;

    public function __construct(private LabReportRequestService $requestService) {}

    /**
     * Import Lab report results
     *
     * @OA\Post (
     *     path="/api/lab-reports/results/imports",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *
     *        @OA\MediaType(
     *          mediaType="multipart/form-data",
     *
     *          @OA\Schema(
     *              required={"lab_test_param_id", "file"},
     *
     *              @OA\Property(property="lab_test_param_id", type="int",format="int64"),
     *              @OA\Property(property="file", type="file"),
     *          )
     *        )
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/ReferrerResource")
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
    public function import(LabReportImportRequest $request): JsonResponse
    {
        $requestDto = (new LabReportImportRequestDTO)->fromRequest($request);

        return $this->responseCreated(
            $this->requestService->import(
                $requestDto
            )
        );
    }
}
