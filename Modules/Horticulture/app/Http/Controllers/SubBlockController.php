<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\SubBlockRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockRequestDTO;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockUpdateRequest;
use OpenApi\Annotations as OA;

class SubBlockController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly SubBlockRequestService $subBlockRequestService) {}

    /**
     * Show sub block detail
     *
     * @OA\Get(
     *     path="/api/sub-blocks/{id}",
     *     tags={"Sub Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Sub Block Id",
     *        in="path",
     *        required = true,
     *
     *        @OA\Schema(
     *          type="integer"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status Code"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code"),
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/SubBlockResource"),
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
     * )
     */
    public function show(Request $request, int $subBlockId): JsonResponse
    {
        return $this->responseOk($this->subBlockRequestService->getDetail($subBlockId));
    }

    /**
     * Update sub block detail
     *
     * @OA\Put(
     *     path="/api/sub-blocks/{id}",
     *     tags={"Sub Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="SubBlock Id",
     *        in="path",
     *        required = true,
     *
     *        @OA\Schema(
     *          type="integer"
     *        ),
     *      ),
     *
     *      @OA\RequestBody(
     *           required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/SubBlockRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status Code"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code"),
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/SubBlockResource"),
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
     * )
     */
    public function update(SubBlockUpdateRequest $request, int $blockId): JsonResponse
    {
        $requestDTO = (new SubBlockRequestDTO)->fromRequest($request);

        return $this->responseOk($this->subBlockRequestService->update($requestDTO, $blockId));
    }

    /**
     * Delete sub block
     *
     * @OA\Delete(
     *     path="/api/sub-blocks/{id}",
     *     tags={"Sub Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Sub Block Id",
     *        in="path",
     *        required = true,
     *
     *        @OA\Schema(
     *          type="integer"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status Code"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code"),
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
     * )
     */
    public function destroy(Request $request, int $subBlockId): JsonResponse
    {
        $this->subBlockRequestService->delete($subBlockId);

        return $this->responseOk([], 'Sub Block has been deleted successfully');
    }
}
