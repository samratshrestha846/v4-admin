<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\UdoseAgDailyMessageRequestService;
use Modules\Horticulture\Http\Requests\UdoseAgDailyMessage\UdoseAgDailyMessageListRequest;
use Modules\Horticulture\Http\Requests\UdoseAgDailyMessage\UdoseAgDailyMessageListRequestDTO;
use OpenApi\Annotations as OA;

class UdoseAgDailyMessageController extends Controller
{
    use ResponseHelper;

    public function __construct(protected UdoseAgDailyMessageRequestService $requestService) {}

    /**
     * Show uDOSE AG Daily Messages List
     *
     * @OA\Get(
     *     path="/api/udose-ags/{udose_ag_id}/daily-messages",
     *     tags={"UDose Ag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="udose_ag_id",
     *         description="Udose ag ID",
     *         in="path",
     *
     *         @OA\Schema(
     *             type="integer",
     *             example="1"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="from_date",
     *         description="Message start date",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string",
     *         ),
     *     ),
     *
     *      @OA\Parameter(
     *         name="to_date",
     *         description="Message end date",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string",
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UdoseAgDailyMessageListResource")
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
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function index(UdoseAgDailyMessageListRequest $request, int $udoseAgId)
    {
        $requestDto = (new UdoseAgDailyMessageListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->requestService->getAllDailyMessages($requestDto, $udoseAgId));
    }
}
