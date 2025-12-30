<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\Block\BlockRequestDTO;
use Modules\Horticulture\Http\Requests\Block\BlockUpdateRequest;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockRequest;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockRequestDTO;
use Modules\Horticulture\Services\BlockRequestService;
use Modules\Horticulture\Services\SubBlockRequestService;
use OpenApi\Annotations as OA;

class BlockController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly BlockRequestService $blockRequestService, private readonly SubBlockRequestService $subBlockRequestService) {}

    /**
     * Show block detail
     *
     * @OA\Get(
     *     path="/api/blocks/{id}",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Block Id",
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
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/BlockResource"),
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
    public function show(Request $request, int $blockId): JsonResponse
    {
        return $this->responseOk($this->blockRequestService->getDetail($blockId));
    }

    /**
     * Update block detail
     *
     * @OA\Put(
     *     path="/api/blocks/{id}",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Block Id",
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
     *          @OA\JsonContent(ref="#/components/schemas/BlockRequest")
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
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/BlockResource"),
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
    public function update(BlockUpdateRequest $request, int $blockId): JsonResponse
    {
        $requestDTO = (new BlockRequestDTO)->fromRequest($request);

        return $this->responseOk($this->blockRequestService->update($requestDTO, $blockId));
    }

    /**
     * Delete block
     *
     * @OA\Delete(
     *     path="/api/blocks/{id}",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Block Id",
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
    public function destroy(Request $request, int $blockId): JsonResponse
    {
        $this->blockRequestService->delete($blockId);

        return $this->responseOk([], 'Block has been deleted successfully');
    }

    /**
     * Show Sub block list block wise
     *
     * @OA\Get (
     *     path="/api/blocks/{id}/sub-blocks",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Block Id",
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
     *          @OA\Property (property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/SubBlockResource")),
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
    public function subBlockList(Request $request, $paddockId): JsonResponse
    {
        return $this->responseOk($this->subBlockRequestService->getListByBlockId($paddockId));
    }

    /**
     * Create sub-block block wise
     *
     * @OA\Post(
     *     path="/api/blocks/{id}/sub-blocks",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Block Id",
     *        in="path",
     *        required = true,
     *
     *        @OA\Schema(
     *          type="integer"
     *        ),
     *      ),
     *
     *      @OA\RequestBody(
     *          required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/SubBlockRequest")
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
     *
     * )
     */
    public function storeSubBlock(SubBlockRequest $request, int $blockId): JsonResponse
    {
        $subBlockRequestDTO = (new SubBlockRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->blockRequestService->createSubBlock($subBlockRequestDTO, $blockId));
    }
}
