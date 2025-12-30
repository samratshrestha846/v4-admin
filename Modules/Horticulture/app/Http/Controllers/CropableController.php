<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\BlockCropRequestService;
use App\Services\RequestServices\Horticulture\BlockRequestService;
use App\Services\RequestServices\Horticulture\SubBlockRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\Cropable\BlockCropableRequest;
use Modules\Horticulture\Http\Requests\Cropable\CropableUpdateRequest;
use Modules\Horticulture\Http\Requests\Cropable\SubBlockCropableRequest;
use OpenApi\Annotations\OpenApi as OA;

class CropableController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected BlockRequestService $blockRequestService,
        protected SubBlockRequestService $subBlockRequestService,
        protected BlockCropRequestService $blockCropRequestService,
    ) {}

    /**
     * Create a crops added to the sub block
     *
     * @OA\POST (
     *     path="/api/sub-blocks/{subblock_id}/crops",
     *     tags={"Subblock"},
     *     description="Create crops in sub block",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="subblock_id",
     *         description="Sub blcok id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *           type="number"
     *         ),
     *     ),
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/CropableRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/BlockCropResource")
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
    public function storeSubBlockCrop(SubBlockCropableRequest $request, int $subBlockId): JsonResponse
    {
        return $this->responseCreated($this->subBlockRequestService->createCrop($request->toDto(), $subBlockId));
    }

    /**
     * Create a crops added to the block
     *
     * @OA\POST (
     *     path="/api/blocks/{block_id}/crops",
     *     tags={"Block"},
     *     description="Create crops in block",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="block_id",
     *         description="Blcok id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *           type="number"
     *         ),
     *     ),
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/CropableRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/BlockCropResource")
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
    public function storeBlockCrop(BlockCropableRequest $request, int $subBlockId): JsonResponse
    {
        return $this->responseCreated($this->blockRequestService->createCrop($request->toDto(), $subBlockId));
    }

    /**
     * Show Subblock crop List
     *
     * @OA\Get (
     *     path="/api/sub-blocks/{subblock_id}/crops",
     *     tags={"Subblock"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="subblock_id",
     *        description="Sub Block id",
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
     *         @OA\JsonContent(properties={
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property(property="body", type="array", items=@OA\Items(type="object", ref="#/components/schemas/BlockCropResource"))
     *
     *        })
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
    public function getSubBlockCrops(Request $request, $subBlockId): JsonResponse
    {
        return $this->responseOk($this->subBlockRequestService->getSubBlockCropList($subBlockId));
    }

    /**
     * Show Block crop List
     *
     * @OA\Get (
     *     path="/api/blocks/{block_id}/crops",
     *     tags={"Block"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="block_id",
     *        description="Block id",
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
     *         @OA\JsonContent(properties={
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property(property="body", type="array", items=@OA\Items(type="object", ref="#/components/schemas/BlockCropResource"))
     *
     *        })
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
    public function getBlockCrops(Request $request, $subBlockId): JsonResponse
    {
        return $this->responseOk($this->blockRequestService->getSubBlockCropList($subBlockId));
    }

    /**
     * Show Cropable detail
     *
     * @OA\Get (
     *     path="/api/cropables/{id}",
     *     tags={"Cropable"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Cropable id",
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
     *         @OA\JsonContent(properties={
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property( ref="#/components/schemas/BlockCropResource")
     *        })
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
    public function getCropableDetail(Request $request, $subBlockId): JsonResponse
    {
        return $this->responseOk($this->blockCropRequestService->getDetail($subBlockId));
    }

    /**
     * Create a crops added to the sub block
     *
     * @OA\PUT (
     *     path="/api/cropables/{id}",
     *     tags={"Cropable"},
     *     description="Update Cropable",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="id",
     *         description="Cropable id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *           type="number"
     *         ),
     *     ),
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/CropableRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/BlockCropResource")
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
    public function updateCropable(CropableUpdateRequest $request, int $cropableId): JsonResponse
    {
        return $this->responseOk($this->blockCropRequestService->update($request->toDto(), $cropableId));
    }

    /**
     * Delete block
     *
     * @OA\Delete(
     *     path="/api/cropables/{id}",
     *     tags={"Cropable"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Cropable Id",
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
    public function destroy(Request $request, int $cropableId): JsonResponse
    {
        $this->blockCropRequestService->delete($cropableId);

        return $this->responseOk([], 'Cropable item has been deleted successfully');
    }
}
