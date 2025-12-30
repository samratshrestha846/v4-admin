<?php

namespace App\Http\Controllers\ServiceLog;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceLog\ServiceLogRequest;
use App\Http\Requests\ServiceLog\ServiceLogRequestDTO;
use App\Services\RequestServices\ServiceLogRequestService;
use Illuminate\Http\JsonResponse;

class ServiceLogController extends Controller
{
    use ResponseHelper;

    public function __construct(protected ServiceLogRequestService $serviceLogRequestService) {}

    /**
     * Create Site Service Log
     *
     * @OA\POST (
     *     path="/api/service-logs",
     *     tags={"Service Log"},
     *     security={{"bearer":{}}},
     *
     *          @OA\RequestBody(
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/ServiceLogRequest")
     *      ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_CREATED,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ServiceLogResource")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *          description="Validation Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *          description="Internal Server Error"
     *      )
     * )
     */
    public function store(ServiceLogRequest $request): JsonResponse
    {
        $requestDTO = (new ServiceLogRequestDTO)->fromRequest($request);

        return $this->responseOk($this->serviceLogRequestService->create($requestDTO));
    }

    /**
     * Update Site Service Log
     *
     * @OA\PUT(
     *     path="/api/service-logs/{id}",
     *     tags={"Service Log"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="number"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *           request="ServiceLog",
     *           description="Site Service Log object to be updated",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ServiceLogRequest")
     *      ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ServiceLogResource")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=403,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error"
     *     )
     * )
     */
    public function update(ServiceLogRequest $request, $id)
    {
        $requestDTO = (new ServiceLogRequestDTO)->fromRequest($request);

        return $this->responseOk($this->serviceLogRequestService->update($requestDTO, (int) $id));
    }
}
