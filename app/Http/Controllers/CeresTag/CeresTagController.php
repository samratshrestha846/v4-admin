<?php

namespace App\Http\Controllers\CeresTag;

use App\AppConstants;
use App\AwsWrapper;
use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\CeresTag\CeresTagAnimalUpdateRequest;
use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant;
use App\Services\RequestServices\CeresTag\CeresTagRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use OpenApi\Annotations as OA;

/**
 * @CeresTagController
 */
class CeresTagController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected CeresTagRequestService $ceresTagRequestService,
        protected AwsWrapper $aws
    ) {}

    /**
     * Show Ceres tag List
     *
     * @OA\Get (
     *     path="/api/ceres-tags",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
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
     *     @OA\Parameter (
     *      name="customer_property_id",
     *      description="Customer Property Id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="number",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *         name="search",
     *         description="Search",
     *         in="query",
     *
     *         @OA\Schema(
     *            type="string",
     *         ),
     *      ),
     *
     *      @OA\Parameter (
     *         name="page_size",
     *         description="Per Size",
     *         in="query",
     *
     *         @OA\Schema(
     *            type="integer",
     *            minimum=1
     *         ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/CeresTagListResource")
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
    public function index(Request $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->ceresTagRequestService->getList(
                $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
                $request->input(
                    'customer_property_id'
                ),
                $request->input('search')
            )
        );
    }

    /**
     * Show Ceres tag List by customer property id
     *
     * @OA\Get (
     *     path="/api/customer-properties/{customer_property_id}/ceres-tags",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="customer_property_id",
     *        description="List by customer property id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *          name="search",
     *          description="Search",
     *          in="query",
     *
     *          @OA\Schema(
     *             type="string"
     *          ),
     *       ),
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
     *      @OA\Parameter (
     *      name="page_size",
     *      description="Per Size",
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
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/CeresTagListResource")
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
    public function ceresTagByCustomerId(Request $request, $customerPropertyId = null): JsonResponse
    {
        return $this->responsePaginate(
            $this->ceresTagRequestService->getListByCustomerPropertyId(
                $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
                $customerPropertyId,
                $request->input('search')
            )
        );
    }

    /**
     * Show Ceres tag detail by id
     *
     * @OA\Get (
     *     path="/api/ceres-tags/{id}",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Detail of cerestag",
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
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object", ref="#/components/schemas/CeresTagResource")
     *       )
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
        return $this->responseOk($this->ceresTagRequestService->getDetailById((int) $id));
    }

    /**
     * Request for ceres tag history retrieval request
     *
     * @OA\Post (
     *     path="/api/ceres-tags/{esn}/history-retrievals",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *         name="esn",
     *         description="ESN of cerestag",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *           type="string"
     *         ),
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(properties={
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *
     *       })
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
    public function requestForHistory(Request $request, string $esn): JsonResponse
    {
        $this->ceresTagRequestService->getDetailByEsn($esn);

        $awsWrapper = App::make(AwsWrapper::class);
        $awsWrapper->push(AppConstants::TASK_CERES_TAG_HISTORY_REQUEST, [$esn]);

        return $this->responseOk(['esn' => $request->input('esn')],
            'History data retrieval request has been submitted.');
    }

    /**
     * Update Ceres tag detail last animal updates
     *
     * @OA\Patch(
     *     path="/api/ceres-tags/{ceres_tag_id}/animal-updates",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *         name="ceres_tag_id",
     *         description="Id of cerestag",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *           type="number"
     *         ),
     *       ),
     *
     *      @OA\RequestBody(
     *        request="Ceres Tag detail update on animal last update",
     *        description="CeresTag Detail animal update date",
     *
     *        @OA\JsonContent(properties={
     *
     *              @OA\Property(property="last_animal_updated_at", type="string", format="time"),
     *              @OA\Property(property="last_animal_taken_off_at", type="string", format="time"),
     *        })
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(properties={
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property(property="body", type="object", ref="#/components/schemas/CeresTagResource")
     *
     *       })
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
    public function updateCeresTagLastAnimalUpdatedAt(
        CeresTagAnimalUpdateRequest $request,
        int $ceresTagDetailId
    ): JsonResponse {
        $ceresTagDetail = $this->ceresTagRequestService->updateAnimalLastUpdatedAt(
            $request->input(CeresTagColumnConstant::LAST_ANIMAL_TAKEN_OFF_AT),
            $request->input(CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT),
            $ceresTagDetailId
        );

        return $this->responseOk($ceresTagDetail, 'History data retrieval request has been submitted.');
    }

    /**
     * Request for ceres tag history retrieval request
     *
     * @OA\Post (
     *     path="/api/ceres-tags/fetch-ceres-tag-details",
     *     tags={"CeresTag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(properties={
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *
     *       })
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
    public function fetchCeresTagDetails(Request $request): JsonResponse
    {
        return $this->responseOk($this->aws->push(AppConstants::FETCH_CERES_TAG_DETAIL, []));
    }
}
