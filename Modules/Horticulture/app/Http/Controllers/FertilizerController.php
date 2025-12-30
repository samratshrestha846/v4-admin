<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\FertilizerRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerListRequest;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerListRequestDTO;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerRequest;
use OpenApi\Annotations as OA;

class FertilizerController extends Controller
{
    use ResponseHelper;

    public function __construct(protected readonly FertilizerRequestService $fertilizerRequestService) {}

    /**
     * Create a fertilizer
     *
     * @OA\Get(
     *     path="/api/fertilizers",
     *     tags={"Fertilizer"},
     *     description="List of fertilizer",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="name",
     *         description="Search Fertilizer by name",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *     ),
     *
     *     @OA\Parameter (
     *         name="status",
     *         description="Search Fertilizer by status",
     *         in="query",
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent( properties = {
     *
     *            @OA\Property(property="status", type="string", description="Status Code"),
     *            @OA\Property(property="message", type="string", description="Message related to the operation"),
     *            @OA\Property(property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/FertilizerResource")),
     *         })
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     * )
     */
    public function index(FertilizerListRequest $listRequest): JsonResponse
    {
        $listRequestDTO = (new FertilizerListRequestDTO($listRequest->input('name'), $listRequest->input('status')));

        return $this->responseOk($this->fertilizerRequestService->getList($listRequestDTO), 'Fertilizer listed successfully');
    }

    /**
     * Create a fertilizer
     *
     * @OA\POST (
     *     path="/api/fertilizers",
     *     tags={"Fertilizer"},
     *     description="Create fertilizer",
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/FertilizerRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/FertilizerResource")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     * )
     */
    public function store(FertilizerRequest $request): JsonResponse
    {
        return $this->responseCreated($this->fertilizerRequestService->create($request->toDto()), 'Fertilizer has been created successfully');
    }

    /**
     * Show Fertilizer Detail
     *
     * @OA\Get (
     *     path="/api/fertilizers/{id}",
     *     tags={"Fertilizer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get fertilizer by id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/FertilizerResource")
     *      )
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
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->fertilizerRequestService->getDetail($id));
    }

    /**
     * Update Fertilizer Detail
     *
     * @OA\Put (
     *     path="/api/fertilizers/{id}",
     *     tags={"Fertilizer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get fertilizer by id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *      @OA\RequestBody (
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/FertilizerRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/FertilizerResource")
     *      )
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
    public function update(FertilizerRequest $fertilizerRequest, $id): JsonResponse
    {
        return $this->responseOk($this->fertilizerRequestService->update($fertilizerRequest->toDto(), $id));
    }
}
