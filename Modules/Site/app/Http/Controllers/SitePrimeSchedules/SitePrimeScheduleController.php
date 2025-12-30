<?php

namespace Modules\Site\Http\Controllers\SitePrimeSchedules;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleListRequest;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleListRequestDTO;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleUpdateRequest;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleUpdateRequestDTO;
use Modules\Site\Services\RequestServices\SitePrimeSchedules\SitePrimeScheduleService;

class SitePrimeScheduleController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SitePrimeScheduleService $sitePrimeScheduleService) {}

    /**
     * List of Site Prime Schedules
     *
     * @OA\Get(
     *     path="/api/udose-sites/{siteId}/prime-schedules",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="siteId",
     *         in="path",
     *         description="Filter by site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int64"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/SitePrimeScheduleListResource")),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index(SitePrimeScheduleListRequest $request, int $siteId): JsonResponse
    {
        $requestDto = (new SitePrimeScheduleListRequestDTO(
            siteId: $siteId
        ));

        return $this->responsePaginate($this->sitePrimeScheduleService->list($requestDto));
    }

    /**
     * Update Site Prime Schedule
     *
     * @OA\Put(
     *     path="/api/udose-sites/{siteId}/prime-schedules",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="siteId",
     *         in="path",
     *         description="Site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/SitePrimeScheduleUpdateRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="data",
     *                 description="Collection of SitePrimeScheduleResource",
     *                 type="array",
     *
     *                 @OA\Items(ref="#/components/schemas/SitePrimeScheduleResource")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Server Error"
     *     )
     * )
     *
     * @throws CustomException
     */
    public function update(SitePrimeScheduleUpdateRequest $request, int $siteId): JsonResponse
    {
        $requestDTO = (new SitePrimeScheduleUpdateRequestDTO)->fromRequest($request);

        return $this->responseOk($this->sitePrimeScheduleService->sync($requestDTO, $siteId));
    }

    /**
     * @OA\Delete(
     *     path="/api/udose-sites/{siteId}/prime-schedules",
     *     summary="Delete all prime schedules by site ID",
     *     description="Deletes all prime schedules associated with a specific site.",
     *     operationId="deleteSitePrimeSchedules",
     *     tags={"UDose Site"},
     *
     *     @OA\Parameter(
     *         name="siteId",
     *         in="path",
     *         required=true,
     *         description="ID of the site",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Prime schedules deleted successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Site not found"
     *     ),
     *
     *     security={{"bearer":{}}},
     * )
     */
    public function destroy(SitePrimeScheduleListRequest $request, int $siteId): JsonResponse
    {
        $this->sitePrimeScheduleService->deleteBySiteId($siteId);

        return $this->responseOk(true);
    }
}
