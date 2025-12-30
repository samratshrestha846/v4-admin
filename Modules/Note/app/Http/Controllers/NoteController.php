<?php

namespace Modules\Note\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Note\Http\Requests\NoteListRequest;
use Modules\Note\Http\Requests\NoteListRequestDTO;
use Modules\Note\Http\Resources\DitUserResource;
use Modules\Note\Models\User;
use Modules\Note\Services\DeviceMaintenanceRequestService;
use Modules\Note\Services\SupplementRefillRequestService;
use OpenApi\Annotations as OA;

class NoteController extends Controller
{
    use ResponseHelper;

    private readonly SupplementRefillRequestService $refillRequestService;

    private readonly DeviceMaintenanceRequestService $deviceMaintenanceRequestService;

    public function __construct(SupplementRefillRequestService $refillRequestService,
        DeviceMaintenanceRequestService $deviceMaintenanceRequestService)
    {
        $this->refillRequestService = $refillRequestService;
        $this->deviceMaintenanceRequestService = $deviceMaintenanceRequestService;
    }

    /**
     * Show Supplement deliveries note List
     *
     * @OA\Get (
     *     path="/api/supplement-deliveries",
     *     tags={"Note"},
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
     *    @OA\Parameter (
     *        name="page_size",
     *        description="Per Size",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="integer",
     *          minimum=1
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="date_from",
     *        description="Date From",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="date_to",
     *        description="Date To",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="performer_id",
     *        description="Performer Id",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="int"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="customer_property_id",
     *        description="Customer Property Id",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="int"
     *        ),
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SupplementRefillListResource")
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
    public function index(NoteListRequest $request): JsonResponse
    {
        $requestDTO = (new NoteListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->refillRequestService->getPaginatedList($requestDTO));
    }

    /**
     * Show Supplement deliveries note details of particular supplement delivery note
     *
     * @OA\Get (
     *     path="/api/supplement-deliveries/{id}",
     *     tags={"Note"},
     *     security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *       name="id",
     *       description="Supplement Refill Id",
     *       in="path",
     *       required=true,
     *
     *       @OA\Schema(
     *           type="integer",
     *           minimum=1
     *       ),
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object", ref="#/components/schemas/SupplementRefillResource")
     *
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
    public function showSupplementRefill(Request $request, $supplementRefillId): JsonResponse
    {
        return $this->responseOk($this->refillRequestService->getDetail($supplementRefillId));
    }

    /**
     * Show Device Maintenance note List
     *
     * @OA\Get (
     *     path="/api/device-maintenances",
     *     tags={"Note"},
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
     *    @OA\Parameter (
     *        name="page_size",
     *        description="Per Size",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="integer",
     *          minimum=1
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="date_from",
     *        description="Date From",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="date_to",
     *        description="Date To",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string",
     *          format="date"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="performer_id",
     *        description="Performer Id",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="int"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="device_serial_number",
     *        description="Device serial number",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string"
     *        ),
     *    ),
     *
     *    @OA\Parameter (
     *        name="customer_property_id",
     *        description="Customer Property Id",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="int"
     *        ),
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SupplementRefillListResource")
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
    public function getDeviceMaintenanceList(NoteListRequest $request): JsonResponse
    {
        $requestDTO = (new NoteListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->deviceMaintenanceRequestService->getPaginatedList($requestDTO));
    }

    /**
     * Show Device maintenance note details of particular supplement delivery note
     *
     * @OA\Get (
     *     path="/api/device-maintenances/{id}",
     *     tags={"Note"},
     *     security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *       name="id",
     *       description="Device maintenance Id",
     *       in="path",
     *       required=true,
     *
     *       @OA\Schema(
     *           type="integer",
     *           minimum=1
     *       ),
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object", ref="#/components/schemas/SupplementRefillResource")
     *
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
    public function showDeviceMaintenance(Request $request, $supplementRefillId): JsonResponse
    {
        return $this->responseOk($this->deviceMaintenanceRequestService->getDetail($supplementRefillId));
    }

    /**
     * Show User list of notes
     *
     * @OA\Get (
     *     path="/api/dit-users",
     *     tags={"Note"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="body", type="array", items=@OA\Items(type="object", ref="#/components/schemas/DitUserResource"))
     *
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
    public function getUserList(Request $request): JsonResponse
    {
        return $this->responseOk(DitUserResource::collection(User::where('status', 'active')->get()));
    }
}
