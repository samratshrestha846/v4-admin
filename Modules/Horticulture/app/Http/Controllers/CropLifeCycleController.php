<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\CropLifeCycleRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\Cropable\CropLifeCycleListDTO;
use Modules\Horticulture\Http\Requests\CropLifeCycle\CropLifeCycleRequest;
use Modules\Horticulture\Http\Requests\CropLifeCycle\CropLifeCycleRequestDTO;
use OpenApi\Annotations as OA;

class CropLifeCycleController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CropLifeCycleRequestService $cropLifeCycleRequestService) {}

    /**
     * Display Crop Life Cycle List.
     *
     * @OA\Get (
     *      path="/api/crop-life-cycles",
     *      tags={"Crop Life Cycle"},
     *      description="Display a listing of the Crop Life Cycle resource.",
     *      security={{"bearer":{}}},
     *
     *      @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_OK,
     *       description="Successfull",
     *
     *       @OA\JsonContent(ref="#/components/schemas/CropLifeCycleListResource")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *  )
     */
    public function index(Request $request): JsonResponse
    {
        $requestDTO = new CropLifeCycleListDTO(
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            cropId: $request->input('crop_id'),
        );

        return $this->responsePaginate($this->cropLifeCycleRequestService->getList($requestDTO));
    }

    /**
     * Display Crop Life Cycle Detail Resource.
     *
     * @OA\Get(
     *      path="/api/crop-life-cycles/{id}",
     *      tags={"Crop Life Cycle"},
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *         name="id",
     *         description="Crop Life Cycle Id",
     *         in="path",
     *         required = true,
     *
     *         @OA\Schema(
     *           type="integer"
     *         ),
     *       ),
     *
     *      @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status",example="ok",),
     *           @OA\Property (property="message", type="string", description="Message",example="Operation Successful",),
     *           @OA\Property (property="body", type="body",ref="#/components/schemas/CropLifeCycleResource"),
     *       )
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *  )
     * /
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->cropLifeCycleRequestService->getDetail($request, $id));
    }

    /**
     * Create Crop Life Cycle Resource
     *
     * @OA\POST (
     *      path="/api/crop-life-cycles",
     *      tags={"Crop Life Cycle"},
     *      description="Create Crop Life Cycle",
     *      security={{"bearer":{}}},
     *
     *      @OA\RequestBody (
     *          required=true,
     *
     *      @OA\JsonContent(ref="#/components/schemas/CropLifeCycleRequest")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_CREATED,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/CropLifeCycleResource")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *  )
     */
    public function store(CropLifeCycleRequest $request): JsonResponse
    {
        $requestDTO = (new CropLifeCycleRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->cropLifeCycleRequestService->store($requestDTO));
    }

    /**
     * Update Crop Life Cycle Resource
     *
     * @OA\Put(
     *      path="/api/crop-life-cycles/{id}",
     *      tags={"Crop Life Cycle"},
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *         name="id",
     *         description="Crop Life Cycle Id",
     *         in="path",
     *         required = true,
     *
     *         @OA\Schema(
     *           type="integer"
     *         ),
     *       ),
     *
     *       @OA\RequestBody(
     *            required=true,
     *
     *           @OA\JsonContent(ref="#/components/schemas/CropLifeCycleRequest")
     *       ),
     *
     *      @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status",example="ok",),
     *           @OA\Property (property="message", type="string", description="Message",example="Operation Successful",),
     *           @OA\Property (property="body", type="body",ref="#/components/schemas/CropLifeCycleResource"),
     *       )
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *  )
     */
    public function update(CropLifeCycleRequest $request, $id): JsonResponse
    {
        $requestDTO = (new CropLifeCycleRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->cropLifeCycleRequestService->update($requestDTO, (int) $id));
    }

    /**
     * Delete Crop Life Cycle Resource
     *
     * @OA\Delete(
     *     path="/api/crop-life-cycles/{id}",
     *     tags={"Crop Life Cycle"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Crop Life Cycle Id",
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
     *          @OA\Property (property="status", type="string", example="ok",),
     *          @OA\Property (property="message", type="string", example="Crop Life Cycle has been deleted successfully."),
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
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->cropLifeCycleRequestService->destroy((int) $id);

        return $this->responseDeleted(true, 'Crop Life Cycle has been deleted successfully.');
    }
}
