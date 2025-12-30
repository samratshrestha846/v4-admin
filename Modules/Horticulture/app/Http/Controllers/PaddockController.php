<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\BlockRequestService;
use App\Services\RequestServices\Horticulture\PaddockRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Request;
use Modules\Horticulture\Http\Requests\Block\BlockRequest;
use Modules\Horticulture\Http\Requests\Block\BlockRequestDTO;
use Modules\Horticulture\Http\Requests\Paddock\PaddockCreateRequest;
use Modules\Horticulture\Http\Requests\Paddock\PaddockCreateRequestDTO;
use Modules\Horticulture\Http\Requests\Paddock\PaddockListRequest;
use Modules\Horticulture\Http\Requests\Paddock\PaddockListRequestDTO;
use OpenApi\Annotations\OpenApi as OA;

class PaddockController extends Controller
{
    use ResponseHelper;

    public function __construct(protected PaddockRequestService $paddockRequestService,
        protected BlockRequestService $blockRequestService) {}

    /**
     * Get Paddock List
     *
     * @OA\Get(
     *     path="/api/paddocks",
     *     tags={"Paddocks"},
     *     description="Get list of paddocks",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="search",
     *         description="Search paddocks by name",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_id",
     *         description="Customer Id",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int64",
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         description="Customer Property Id",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int64",
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/PaddockListResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     * )
     */
    public function index(PaddockListRequest $request): JsonResponse
    {
        $paddockListRequestDTO = (new PaddockListRequestDTO(
            search: $request->input('search'),
            customerId: $request->input('customer_id'),
            customerPropertyId: $request->input('customer_property_id'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
        ));

        return $this->responsePaginate($this->paddockRequestService->getList($paddockListRequestDTO));
    }

    /**
     * Show block detail
     *
     * @OA\Get(
     *     path="/api/paddocks/{id}",
     *     tags={"Paddocks"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Paddock Id",
     *        in="path",
     *        required = true,
     *
     *        @OA\Schema(
     *          type="integer"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status Code",example="ok"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code",example="Operation Successful"),
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/PaddockResource"),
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
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->paddockRequestService->getDetail($request, (int) $id));
    }

    /**
     * Create a Paddock
     *
     * @OA\POST (
     *     path="/api/paddocks",
     *     tags={"Paddocks"},
     *     description="Create paddock",
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *     @OA\JsonContent(ref="#/components/schemas/PaddockCreateRequest")
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/PaddockResource")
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
    public function store(PaddockCreateRequest $request): JsonResponse
    {
        $paddockCreateRequestDTO = (new PaddockCreateRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->paddockRequestService->create($paddockCreateRequestDTO));
    }

    /**
     * Update Paddock detail
     *
     * @OA\Put(
     *     path="/api/paddocks/{id}",
     *     tags={"Paddocks"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Paddock Id",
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
     *          @OA\JsonContent(ref="#/components/schemas/PaddockCreateRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", example="ok"),
     *          @OA\Property (property="message", type="string", description="Message", example="Data modified successfully"),
     *          @OA\Property (property="body", type="body",ref="#/components/schemas/PaddockResource"),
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
    public function update(PaddockCreateRequest $request, $id)
    {
        $paddockCreateRequestDTO = (new PaddockCreateRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->paddockRequestService->update($paddockCreateRequestDTO, (int) $id));
    }

    /**
     * Delete Paddock
     *
     * @OA\DELETE (
     *     path="/api/paddocks/{id}",
     *     tags={"Paddocks"},
     *     description="Delete paddock",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="id",
     *         in="path",
     *         description="Paddock Id",
     *
     *         @OA\Schema (
     *             type="integer",
     *             format="int64",
     *         ),
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_ACCEPTED,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Deleted successfully"),
     *         ),
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden"),
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated"),
     *     ),
     *
     *     @OA\Response (
     *         response=\Illuminate\Http\Response::HTTP_NOT_FOUND,
     *         description="Not Found Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/NotFound"),
     *     ),
     *
     * )
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->paddockRequestService->delete($request, (int) $id);

        return $this->responseDeleted();
    }

    /**
     * Show block list paddock wise
     *
     * @OA\Get (
     *     path="/api/paddocks/{id}/blocks",
     *     tags={"Paddocks"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Paddock Id",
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
     *          @OA\Property (property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/BlockResource")),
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
    public function blockList(Request $request, $paddockId): JsonResponse
    {
        return $this->responseOk($this->blockRequestService->getListByPaddockId($paddockId));
    }

    /**
     * Create block paddock wise
     *
     * @OA\Post(
     *     path="/api/paddocks/{id}/blocks",
     *     tags={"Paddocks"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Paddock Id",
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
     *         @OA\JsonContent(ref="#/components/schemas/BlockRequest")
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
     *
     * )
     */
    public function storeBlock(BlockRequest $request, int $paddockId): JsonResponse
    {
        $blockRequestDTO = (new BlockRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->paddockRequestService->createBlock($blockRequestDTO, $paddockId));
    }
}
