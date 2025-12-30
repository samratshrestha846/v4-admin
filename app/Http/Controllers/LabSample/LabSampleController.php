<?php

namespace App\Http\Controllers\LabSample;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabTest\LabSampleListRequest;
use App\Http\Requests\LabTest\LabSampleListRequestDTO;
use App\Http\Requests\LabTest\LabSampleRequest;
use App\Http\Requests\LabTest\LabSampleRequestDTO;
use App\Http\Resources\Lab\LabSampleResource;
use App\Services\RequestServices\Lab\LabSampleRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @LabSampleController
 */
class LabSampleController extends Controller
{
    use ResponseHelper;

    public function __construct(
        private LabSampleRequestService $labSampleRequestService
    ) {}

    /**
     * Show Lab Sample List
     *
     * @OA\Get (
     *     path="/api/lab-samples",
     *     tags={"Lab"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *     description="Lab Sample List Request body data",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleListRequest")
     *     ),
     *
     * @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleListResource")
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
     *     ),
     * )
     */
    public function index(LabSampleListRequest $request): JsonResponse
    {
        $requestDTO = (new LabSampleListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->labSampleRequestService->getList($requestDTO));
    }

    /**
     * @return LabSampleResource
     */
    /**
     * Show Lab Sample Detail
     *
     * @OA\Get (
     *     path="/api/lab-samples/{id}",
     *     tags={"Lab"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="Lab sample id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     * @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleResource")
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
     *     ),
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->labSampleRequestService->getDetail((int) $id));
    }

    /**
     * @return LabSampleResource
     */
    /**
     * Create a Lab Sample
     *
     * @OA\Post(
     *     path="/api/lab-samples",
     *     tags={"Lab"},
     *     security={{"bearer":{}}},
     *
     * @OA\RequestBody(
     *     request="AddLabSample",
     *     description="LabSample object to be stored",
     *
     *     @OA\MediaType(
     *           mediaType="multipart/form-data",
     *
     *           @OA\Schema(
     *               allOf={
     *                  @OA\Schema(ref="#components/schemas/LabSample"),
     *                  @OA\Schema(
     *
     *                       @OA\Property(
     *                           description="File",
     *                           property="file",
     *                           type="string", format="binary",
     *
     *                       )
     *                   )
     *               }
     *           )
     *       )
     *    ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_CREATED,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleResource")
     *     ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     * )
     *
     * @throws CustomException
     */
    public function store(LabSampleRequest $request): JsonResponse
    {
        $labSampleRequestDTO = (new LabSampleRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->labSampleRequestService->create($labSampleRequestDTO, $request));
    }

    /**
     * @return LabSampleResource
     */
    /**
     * Update a Lab Sample
     *
     * @OA\Post(
     *     path="/api/lab-samples/{id}",
     *     tags={"Lab"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="Lab sample id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     * @OA\RequestBody(
     *     request="AddLabSample",
     *     description="LabSample object to be stored",
     *
     *     @OA\MediaType(
     *           mediaType="multipart/form-data",
     *
     *           @OA\Schema(
     *               allOf={
     *                  @OA\Schema(ref="#components/schemas/LabSample"),
     *                  @OA\Schema(
     *
     *                       @OA\Property(
     *                           description="File",
     *                           property="file",
     *                           type="string", format="binary",
     *
     *                       )
     *                   )
     *               }
     *           )
     *       )
     *    ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabSampleResource")
     *     ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     * )
     *
     * @throws CustomException
     */
    public function update(LabSampleRequest $request, $id)
    {
        $labSampleRequestDTO = (new LabSampleRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->labSampleRequestService->update($labSampleRequestDTO, $request, (int) $id));
    }

    public function labSampleList(Request $request)
    {
        return $this->responsePaginate($this->labSampleRequestService->getLabSampleList($request));
    }

    public function labSampleDetails(Request $request, $id)
    {
        return $this->responseOk($this->labSampleRequestService->getLabSampleDetails($request, (int) $id));
    }

    /**
     * Dropdown List of Lab Sample
     *
     * @OA\Get(
     *     path="/api/dropdown/lab-samples",
     *     tags={"Dropdown"},
     *     security={{"bearer": {}}},
     *
     *     @OA\Parameter(
     *         name="page",
     *         description="Page Number",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer",
     *             minimum=1
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="site_id",
     *         description="Site Id",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         description="Customer Property Id",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="search",
     *         description="Search by Sample Id or Paddock Name",
     *         in="query",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/LabSampleResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     )
     * )
     */
    public function dropdown(LabSampleListRequest $request): JsonResponse
    {
        $requestDTO = (new LabSampleListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->labSampleRequestService->dropDown($requestDTO));
    }
}
