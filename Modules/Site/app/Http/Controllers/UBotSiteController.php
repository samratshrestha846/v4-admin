<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\TankSetting\TankSettingRequestDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Site\Http\Requests\UbotSite\UBotSiteCreateRequest;
use Modules\Site\Http\Requests\UbotSite\UbotSiteListRequest;
use Modules\Site\Http\Requests\UbotSite\UbotSiteListRequestDTO;
use Modules\Site\Http\Requests\UbotSite\UBotSiteRequestDTO;
use Modules\Site\Http\Requests\UbotSite\UBotSiteUpdateRequest;
use Modules\Site\Services\RequestServices\UBotSiteService;
use OpenApi\Annotations as OA;

class UBotSiteController extends Controller
{
    use ResponseHelper;

    public function __construct(protected UBotSiteService $ubotSiteService) {}

    /**
     * List of UBot Site
     *
     * @OA\Get(
     *     path="/api/ubot-sites",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search By Site Name, Site Number, Device Serial Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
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
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UBotSiteListResource")
     *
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
    public function index(UbotSiteListRequest $request): JsonResponse
    {
        $requestDto = (new UbotSiteListRequestDTO(
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            customerPropertyId: $request->input('customer_property_id'),
            customerId: $request->input('customer_id'),
            status: $request->input('status'),
        ));

        return $this->responsePaginate($this->ubotSiteService->list($requestDto));
    }

    /**
     * Show Detail of UBot Site
     *
     * @OA\Get (
     *     path="/api/ubot-sites/{id}",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Site Id",
     *
     *      @OA\Schema(
     *          type="numeric"
     *      ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UBotSiteResources")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *)
     */
    public function show(Request $request, $id)
    {
        return $this->responseOk($this->ubotSiteService->show($request, $id));
    }

    /**
     * Dropdown List of UBot Site
     *
     * @OA\Get(
     *     path="/api/dropdown/ubot-sites",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UBotSiteDropdownResource")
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
    public function dropdown(Request $request)
    {
        return $this->responseOk($this->ubotSiteService->dropdown($request));
    }

    /**
     * Create UBot Site
     *
     * @OA\Post(
     *     path="/api/ubot-sites",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/UBotSiteCreateRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UBotSiteResources")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *         description="Validation Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Internal Server Error"
     *     )
     * )
     *
     * @throws CustomException
     */
    public function store(UBotSiteCreateRequest $request): JsonResponse
    {
        $ubotSiteRequestDTO = (new UBotSiteRequestDTO)->fromRequest($request);
        $tankSettingRequestDTO = (new TankSettingRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->ubotSiteService->create($ubotSiteRequestDTO, $tankSettingRequestDTO));
    }

    /**
     * Update UBot Site
     *
     * @OA\PUT(
     *     path="/api/ubot-sites/{id}",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="id",
     *      in="path",
     *      description="Site ID",
     *      required=true,
     *
     *     @OA\Schema(
     *         type="numeric",
     *      )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/UBotSiteUpdateRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_CREATED,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UBotSiteResources")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *         description="Validation Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Internal Server Error"
     *     )
     * )
     *
     * @throws CustomException
     */
    public function update(UBotSiteUpdateRequest $request, $id): JsonResponse
    {
        $ubotSiteRequestDTO = (new UBotSiteRequestDTO)->fromRequest($request);
        $tankSettingRequestDTO = (new TankSettingRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->ubotSiteService->update($ubotSiteRequestDTO, $tankSettingRequestDTO, (int) $id));
    }

    /**
     * Show Ubot Site Record Summary
     *
     *
     * @OA\Get(
     *     path="/api/ubot-sites/{id}/ubot-record-summary",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Ubot Site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *          name="date_from",
     *          in="query",
     *          description="Date from",
     *
     *          @OA\Schema(
     *              type="sting",
     *              format="date"
     *          ),
     *      ),
     *
     **     @OA\Parameter(
     *          name="date_to",
     *          in="query",
     *          description="Date to",
     *
     *          @OA\Schema(
     *              type="sting",
     *              format="date"
     *          ),
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="ubot_record_hours", type="array", items=@OA\Items(type="object",ref="#/components/schemas/UBotRecordHourShortResources")),
     *          )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     )
     * )
     */
    public function ubotSummary(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->ubotSiteService->getUbotSummary($request, $id));
    }

    /**
     * Show Ubot Site Cumulative Rainfall
     *
     *
     * @OA\Get(
     *     path="/api/ubot-sites/{id}/cumulative-rainfalls",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Ubot Site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *          name="date_from",
     *          in="query",
     *          description="Date from",
     *
     *          @OA\Schema(
     *              type="sting",
     *              format="date"
     *          ),
     *      ),
     *
     **     @OA\Parameter(
     *          name="date_to",
     *          in="query",
     *          description="Date to",
     *
     *          @OA\Schema(
     *              type="sting",
     *              format="date"
     *          ),
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *             @OA\Property(
     *                  property="data",
     *                  type="array",
     *
     *                  @OA\Items(
     *
     *                      @OA\Property(property="id", type="integer", format="int64"),
     *                      @OA\Property(property="rainfall", type="number", format="double"),
     *                      @OA\Property(property="date", type="string")
     *                 )
     *              )
     *          )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     )
     * )
     */
    public function ubotCumulativeRainfall(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->ubotSiteService->getUbotCumulativeRainfall($request, $id));
    }

    /**
     * Show Ubot Site Hourly Rainfall
     *
     * @OA\Get(
     *     path="/api/ubot-sites/{id}/hourly-rainfalls",
     *     tags={"UBot Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Ubot Site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_from",
     *         in="query",
     *         description="Date from",
     *
     *         @OA\Schema(
     *             type="string",
     *             format="date"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_to",
     *         in="query",
     *         description="Date to",
     *
     *         @OA\Schema(
     *             type="string",
     *             format="date"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", description="Status", title="Status"),
     *             @OA\Property(property="message", type="string", description="Message", title="Message"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *
     *                 @OA\Items(
     *
     *                     @OA\Property(property="id", type="integer", format="int64"),
     *                     @OA\Property(property="rainfall", type="number", format="double"),
     *                     @OA\Property(property="message_date", type="string")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=403,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     )
     * )
     */
    public function ubotHourlyRainfall(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->ubotSiteService->getUbotHourlyRainfall($request, $id));
    }
}
