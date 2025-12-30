<?php

namespace App\Http\Controllers\Log;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Log\LogCreateRequest;
use App\Http\Requests\Log\LogCreateRequestDTO;
use App\Http\Requests\Log\LogListRequest;
use App\Http\Requests\Log\LogRequestDTO;
use App\Services\RequestServices\LogRequestService;
use Illuminate\Http\JsonResponse;

class LogController extends Controller
{
    use ResponseHelper;

    public function __construct(protected LogRequestService $logRequestService) {}

    /**
     * Show Log List
     *
     * @OA\Get (
     *     path="/api/logs",
     *     tags={"Log"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="model_type",
     *      description="Model Type",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="model_id",
     *      description="Model ID",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="type",
     *      description="Type",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="user_id",
     *      description="User ID",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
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
    public function index(LogListRequest $request): JsonResponse
    {
        $requestDto = (new LogRequestDTO(
            modelType: (string) $request->input('model_type'),
            modelId: (int) $request->input('model_id'),
            type: (string) $request->input('type'),
            userId: (int) $request->input('user_id'),
            search: (string) $request->input('search'),
            pageSize: (int) $request->input('page_size'),
        ));

        return $this->responsePaginate($this->logRequestService->getList($requestDto));
    }

    /**
     * Create Log
     *
     * @OA\POST (
     *     path="/api/logs",
     *     tags={"Log"},
     *     description="Create Log",
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/LogRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Created Successfully",
     *
     *          @OA\JsonContent(ref="#/components/schemas/LogResource")
     *     ),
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
     * )
     */
    public function store(LogCreateRequest $request): JsonResponse
    {
        $requestDTO = (new LogCreateRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->logRequestService->create($requestDTO));
    }
}
