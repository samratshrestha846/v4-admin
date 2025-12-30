<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgListRequest;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgListRequestDTO;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgRequest;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgRequestDTO;
use Modules\Horticulture\Services\UDoseAgRequestService;
use OpenApi\Annotations as OA;

class UDoseAgController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly UDoseAgRequestService $service) {}

    /**
     * Show UDose Ag List
     *
     * @OA\Get (
     *     path="/api/udose-ags",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="search",
     *        description="Search UDose Ag by name, serial number, and trailer number",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *           name="customer_id",
     *           description="Customer Id",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="integer",
     *               minimum=1
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *           name="status",
     *           description="Status",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="integer",
     *               minimum=1,
     *               enum={0: App\Constants\Status::STATUS_INACTIVE_NAME, 1: App\Constants\Status::STATUS_ACTIVE_NAME, 2: App\Constants\Status::STATUS_TEST_SITE_NAME}
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *           name="is_alarmed",
     *           description="Is Alarmed",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="boolean",
     *               minimum=0,
     *               enum={0: App\Constants\Status::STATUS_ALARMED_NAME, 1: App\Constants\Status::STATUS_NON_ALARMED_NAME}
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *           name="is_running",
     *           description="Is Running",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="boolean",
     *               minimum=0,
     *               enum={0: App\Constants\Status::STATUS_RUNNING_NAME, 1: App\Constants\Status::STATUS_NON_RUNNING_NAME}
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *          name="page_size",
     *          description="Per Size",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="integer",
     *              minimum=1
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *           name="page",
     *           description="Page Number",
     *           in="query",
     *
     *           @OA\Schema(
     *              type="integer",
     *              minimum=0
     *           ),
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UDoseAgListResource")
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
    public function index(UDoseAgListRequest $request): JsonResponse
    {
        $requestDTO = (new UDoseAgListRequestDTO(
            search: $request->input('search'),
            status: $request->input('status'),
            isRunning: $request->input('is_running'),
            isAlarmed: $request->input('is_alarmed'),
            customerId: $request->input('customer_id'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
        ));

        return $this->responsePaginate($this->service->getList($requestDTO));
    }

    /**
     * Create a UDose Ag
     *
     * @OA\Post(
     *     path="/api/udose-ags",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\RequestBody(
     *        request="AddUDoseAg",
     *        description="UDose Ag object to be stored",
     *
     *        @OA\JsonContent(ref="#/components/schemas/UDoseAgRequest")
     *     ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_CREATED,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UDoseAgResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *       ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *       ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *       ),
     * )
     *
     * @throws CustomException
     */
    public function store(UDoseAgRequest $request): JsonResponse
    {
        $requestDTO = (new UDoseAgRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->service->create($requestDTO));
    }

    /**
     * Show UDose Ag Detail
     *
     * @OA\Get (
     *     path="/api/udose-ags/{id}",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get udose ag by id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="data", type="object", ref="#/components/schemas/UDoseAgResource")
     *        )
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
        return $this->responseOk($this->service->getDetail($id));
    }

    /**
     * Show UDose Ag Site Activity
     *
     * @OA\Get (
     *     path="/api/udose-ags/{id}/site-activities",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get udose ag by id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="data", type="object", ref="#/components/schemas/UDoseAgResource")
     *        )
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
    public function siteActivitiesById(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->service->getUDoseAgSiteActivityList($id));
    }

    /**
     * Update UDoseAg Api
     *
     * @OA\Put(
     *     path="/api/udose-ags/{id}",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *           name="id",
     *           required=true,
     *           description="Enter udose ag id Eg:1",
     *           in="path",
     *
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *
     *       @OA\RequestBody(
     *          request="AddUDoseAg",
     *          description="UDose Ag object to be stored",
     *
     *          @OA\JsonContent(ref="#/components/schemas/UDoseAgRequest")
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object", ref="#/components/schemas/UDoseAgResource")
     *       )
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
    public function update(UDoseAgRequest $request, int $id): JsonResponse
    {
        $requestDto = (new UDoseAgRequestDTO)->fromRequest($request);

        return $this->responseUpdated(
            $this->service->update(
                $requestDto,
                $id
            )
        );
    }

    /**
     * @OA\Delete (
     *     path="/api/udose-ags/{id}",
     *     tags={"UDose Ag"},
     *     summary="Delete a udose ag",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         name="id",
     *         in="path",
     *         description="Udose Ag id",
     *         required=true,
     *
     *         @OA\Schema (type="integer")
     *   ),
     *
     *     @OA\Response (
     *         response=Illuminate\Http\Response::HTTP_NO_CONTENT,
     *         description="No Content"
     *     ),
     *     @OA\Response (
     *         response=Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent (ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *         response=Illuminate\Http\Response::HTTP_NOT_FOUND,
     *         description="Not Found",
     *
     *         @OA\JsonContent (ref="#/components/schemas/NotFound")
     *     ),
     *
     *     @OA\Response (
     *          response=Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *          description="Internal Server Error"
     *     ),
     * )
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->responseDeleted();
    }

    /**
     * UDose Ag latest activities
     *
     * @OA\Get(
     *     path="/api/udose-ags/latest/activities",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="array", items=@OA\Items(type="object", ref="#/components/schemas/UDoseAgSiteActivityResource")),
     *       )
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
    public function latestActivities(Request $request): JsonResponse
    {
        return $this->responseOk($this->service->getLatestActivities());
    }

    /**
     * UDose Ag latest activities
     *
     * @OA\Get(
     *     path="/api/udose-ags/site-activities",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="array", items=@OA\Items(type="object", ref="#/components/schemas/UDoseAgSiteActivityResource")),
     *       )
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
    public function siteActivities(Request $request): JsonResponse
    {
        return $this->responsePaginate($this->service->getSiteActivities());
    }
}
