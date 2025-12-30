<?php

namespace App\Http\Controllers\LabTestParam;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabTest\LabTestParamListRequest;
use App\Http\Requests\LabTest\LabTestParamListRequestDTO;
use App\Services\RequestServices\Lab\LabTestParamRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @LabTestParamController
 */
class LabTestParamController extends Controller
{
    use ResponseHelper;

    public function __construct(protected LabTestParamRequestService $labTestParamRequestService) {}

    /**
     * @return mixed
     */
    /**
     * Show Lab Test Parameter List
     *
     * @OA\Get (
     *     path="/api/lab-test-params",
     *     tags={"Lab Test Params"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="lab_sample_type_id",
     *      description="Filter by lab sample type id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="test_type",
     *      description="Filter by test type",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestParamResource")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     * )
     */
    public function index(LabTestParamListRequest $request)
    {
        $labTestTypeRequestDTO = (new LabTestParamListRequestDTO(
            labSampleTypeId: $request->input('lab_sample_type_id'),
            testType: $request->input('test_type')
        ));

        return $this->responseOk($this->labTestParamRequestService->getAll($labTestTypeRequestDTO));
    }

    /**
     * Show Lab Test Params Detail
     *
     * @OA\Get (
     *     path="/api/lab-test-params/{id}",
     *     tags={"Lab Test Params"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     description="Lab Test Param Id",
     *     in="path",
     *     required=true,
     *
     *     @OA\Schema(
     *     type="integer",
     *     minimum=1
     *     )
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabTestParamResource")
     *   ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *  ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     * ),
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->labTestParamRequestService->getDetail((int) $id));
    }
}
