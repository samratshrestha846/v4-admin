<?php

namespace App\Http\Controllers\Livestock;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Livestock\LivestockRequest;
use App\Http\Requests\Livestock\LivestockRequestDTO;
use App\Http\Requests\Referrer\ReferrerListRequest;
use App\Services\RequestServices\Livestock\LivestockRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class LivestockController extends Controller
{
    use ResponseHelper;

    public function __construct(private LivestockRequestService $livestockRequestService) {}

    /**
     * Show Livestock List
     *
     * @OA\Get (
     *     path="/api/livestocks",
     *     tags={"Livestock"},
     *     security={{"bearer":{}}},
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
    public function index(ReferrerListRequest $request): JsonResponse
    {
        return $this->responseOk($this->livestockRequestService->getAllLivestock());
    }

    /**
     * Create Livestock Api
     *
     * @OA\Post (
     *     path="/api/livestocks",
     *     tags={"Livestock"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/LivestockRequest")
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
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/LivestockResource")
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
    public function store(LivestockRequest $request): JsonResponse
    {
        $requestDto = (new LivestockRequestDTO)->fromRequest($request);

        return $this->responseCreated(
            $this->livestockRequestService->create(
                $requestDto
            )
        );
    }

    /**
     * Update Livestock Api
     *
     * @OA\Put (
     *     path="/api/livestocks/{id}",
     *     tags={"Livestock"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="Livestock  Id",
     *          required=true,
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/LivestockRequest")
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
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/LivestockResource")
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
    public function update(LivestockRequest $request, int $id): JsonResponse
    {
        $requestDto = (new LivestockRequestDTO)->fromRequest($request);

        return $this->responseOk(
            $this->livestockRequestService->update(
                $requestDto,
                $id
            )
        );
    }

    /**
     * Get Detail of Livestock Api
     *
     * @OA\Get (
     *     path="/api/livestocks/{id}",
     *     tags={"Livestock"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="Livestock Id",
     *          required=true,
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/LivestockResource")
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
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk(
            $this->livestockRequestService->getLivestockDetail(
                $id
            )
        );
    }
}
