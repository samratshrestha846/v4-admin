<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\HealthCheck\HealthCheckSettingsDTO;
use App\Http\Requests\HealthCheck\HealthCheckSettingsRequest;
use App\Models\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\Device;
use Modules\Site\Exports\UdoseHourlyMessageExportChunk;
use Modules\Site\Exports\UdoseListExport;
use Modules\Site\Http\Requests\SiteAnimalDemographicsDTO;
use Modules\Site\Http\Requests\SiteCreateRequestDTO;
use Modules\Site\Http\Requests\UDoseSite\SiteAnimalDemographicRequest;
use Modules\Site\Http\Requests\UDoseSite\UdoseHourlyMessageRequest;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteCreateRequest;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteDashboardListRequest;
use Modules\Site\Http\Requests\UDoseSite\UdoseSiteDropdownListRequest;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteKpiRequest;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteListRequest;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteListRequestDTO;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteUpdateRequest;
use Modules\Site\Services\RequestServices\UDoseSiteService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * @UDoseSiteController
 */
class UDoseSiteController extends Controller
{
    use ResponseHelper;

    public function __construct(protected UDoseSiteService $siteService) {}

    /**
     * List of UDose Site
     *
     * @OA\Get(
     *     path="/api/udose-sites",
     *     tags={"UDose Site"},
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
     *         name="assigned_to_me",
     *         in="query",
     *         description="Filter all the sites which comes under the customer property assigned to me",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="boolean"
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
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Specify the sorting criteria in the format 'column#sort_order' or 'relation.column#sort_order'.",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string",
     *
     *          )
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UDoseSiteListResource")
     *
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(UDoseSiteListRequest $request): JsonResponse
    {
        $requestDto = (new UDoseSiteListRequestDTO(
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            sortBy: $request->input('sort', 'id'),
            sortDirection: $request->input('direction', 'desc'),
            with: $request->input('with'),
            request: $request
        ));

        return $this->responsePaginate($this->siteService->list($requestDto));
    }

    /**
     * List of UDose Site
     *
     * @OA\Get(
     *     path="/api/dropdown/udose-sites",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="customer_property_id",
     *          in="query",
     *          description="Filter By customer property by id",
     *          required=false,
     *
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *
     *     @OA\Parameter(
     *          name="is_device_installed",
     *          in="query",
     *          description="Is Device Present or iinstalled in site.",
     *          required=false,
     *
     *          @OA\Schema(
     *              type="boolean"
     *          )
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UDoseSiteDropdownResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function dropdown(UdoseSiteDropdownListRequest $request): JsonResponse
    {
        return $this->responseOk($this->siteService->dropDown($request->toDto()));
    }

    /**
     * Create Site V1
     *
     * @OA\Post (
     *     path="/api/udose-sites",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *        required=true,
     *
     *        @OA\JsonContent(ref="#/components/schemas/UDoseSiteCreateRequest")
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function store(UDoseSiteCreateRequest $request): JsonResponse
    {
        $requestDto = (new SiteCreateRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->siteService->create($requestDto));
    }

    /**
     * Show Detail of UDose Site
     *
     * @OA\Get (
     *     path="/api/udose-sites/{id}",
     *     tags={"UDose Site"},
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
     *      @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);

        return $this->responseOk($this->siteService->getById($id, $dateFrom, $dateTo));
    }

    /**
     * Update UDose Site Device
     *
     * @OA\Patch(
     *     path="/api/udose-sites/{id}",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *     summary="Update device association for a UDose site",
     *     description="Updates the device ID for a specific UDose site after validation",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the site to update",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int64"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Device ID to associate with the site",
     *
     *         @OA\JsonContent(
     *             required={"device_id"},
     *
     *             @OA\Property(
     *                 property="device_id",
     *                 type="integer",
     *                 description="ID of a valid UDose device",
     *                 example=12345
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Site updated successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(
     *                     property="device_id",
     *                     type="array",
     *
     *                     @OA\Items(type="string", example="The selected device id is invalid.")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Server error"
     *     )
     * )
     */
    public function updatePatch(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => [
                'nullable', 'numeric',
                Rule::in(Device::query()
                    ->whereRelation('deviceConfiguration', DeviceConfigurationColumnConstant::TYPE,
                        Constants::CONFIGURATION_UDOSE)
                    ->pluck(DeviceConfigurationColumnConstant::ID)
                    ->toArray()),
                Rule::unique(Site::class)->ignore($id),
            ],
        ]);

        return $this->responseOk($this->siteService->updatePatch($validated, $id));
    }

    /**
     * Update Site
     *
     * @OA\Put (
     *     path="/api/udose-sites/{id}",
     *     tags={"UDose Site"},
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
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/UDoseSiteUpdateRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function update(UDoseSiteUpdateRequest $request, $id): JsonResponse
    {
        $requestDTO = (new SiteCreateRequestDTO)->fromRequest($request);

        return $this->responseOk($this->siteService->update($requestDTO, (int) $id));
    }

    /**
     * Update Site
     *
     * @OA\Patch (
     *     path="/api/udose-sites/{id}/site-animal-demographics",
     *     tags={"UDose Site"},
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
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteAnimalDemographicRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function updateSiteAnimalDemographics(SiteAnimalDemographicRequest $request, int $id): JsonResponse
    {
        $requestDTO = (new SiteAnimalDemographicsDTO)->fromRequest($request);

        return $this->responseOk($this->siteService->updateSiteAnimalDemographics($requestDTO, $id));
    }

    /**
     * Export UDOSE lists.
     *
     *
     * @OA\Get(
     *     path="/api/export/udose-lists",
     *     tags={"Export"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="filterable[customer_id]",
     *         in="query",
     *         description="Customer Id",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="filterable[property_id]",
     *         in="query",
     *         description="Property Id",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="filterable[region_id]",
     *         in="query",
     *         description="Region Id",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="filterable[credit_type]",
     *         in="query",
     *         description="Credit Type",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="filterable[status]",
     *         in="query",
     *         description="Status",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="filterable[dosing_mode]",
     *         in="query",
     *         description="Dosing Mode",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="number"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\Attachable()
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
    public function export(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new UdoseListExport($this->siteService->export($request)),
            'udose-sites_'.Carbon::now()->format('Ymd_His').'.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    /**
     * Export UDOSE site hourly message.
     *
     *
     * @OA\Get(
     *     path="/api/export/udose-hourly-messages",
     *     tags={"Export"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="custmer_property_ids",
     *         in="query",
     *         description="Customer property Ids",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="array",
     *
     *             @OA\Items(type="integer")
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="site_ids",
     *         in="query",
     *         description="Site Ids",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="array",
     *
     *             @OA\Items(type="integer")
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_from",
     *         in="query",
     *         description="date_from",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="date"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_to",
     *         in="query",
     *         description="date_to",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="date"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="timezone",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\Attachable()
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
    public function exportUDoseSiteHourlyData(UdoseHourlyMessageRequest $request): BinaryFileResponse
    {
        return Excel::download(
            new UdoseHourlyMessageExportChunk($request->toDto()),
            'udose-sites-houlry-messages-report-'.Carbon::now()->format('Ymd_His').'.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    /**
     * Shows UDose site record summary
     *
     *
     * @OA\Get(
     *     path="/api/udose-sites/{id}/udose-record-summary",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Udose Site Id",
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
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object",
     *                  @OA\Property(property="id", type="integer"),
     *                  @OA\Property(property="name", type="string"),
     *                  @OA\Property(property="alarm_message", type="string"),
     *                  @OA\Property(property="udose_record_hours",type="array",@OA\Items(type="object")),
     *                  @OA\Property(property="udose_record_four_hours", type="array",@OA\Items(type="object")),
     *                  @OA\Property(property="health", type="array", @OA\Items(type="object")),
     *              )
     *       )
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
    public function udoseSummary(Request $request, int $id): JsonResponse
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->responseOk($this->siteService->getUdoseSummary($id, $dateFrom, $dateTo));
    }

    protected function getDateFromRequest(Request $request): array
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        if (! $dateFrom) {
            $dateFrom = \Carbon\Carbon::now()->subDays(3)->toDateString();
        }
        if (! $dateTo) {
            $dateTo = Carbon::now()->toDateTimeString();
        } else {
            $dateTo = Carbon::parse($dateTo);
            if ($dateTo->isToday()) {
                $dateTo = Carbon::now()->toDateTimeString();
            }
        }

        return [$dateFrom, $dateTo];
    }

    /**
     * Shows UDose site record summary
     *
     *
     * @OA\Get(
     *     path="/api/udose-sites/{id}/battery-solar-voltage",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="UDose Site Id",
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
     *         response=200,
     *         description="Successful",
     *     ),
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
    public function batterySolarVoltage(Request $request, $id): JsonResponse
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->responseOk($this->siteService->getBatterySolarVoltage($id, $dateFrom, $dateTo));
    }

    /**
     * Shows UDose site conductivity
     *
     *
     * @OA\Get(
     *     path="/api/udose-sites/{id}/conductivity",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="UDose Site Id",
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
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="data", type="object",
     *                   @OA\Property(property="conductivity",type="array",@OA\Items(type="object")),
     *                   @OA\Property(property="setting", type="array",@OA\Items(type="object")),
     *                   @OA\Property(property="site", type="array", @OA\Items(type="object")),
     *               )
     *        )
     *      ),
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
    public function conductivity(Request $request, $id): JsonResponse
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->responseOk($this->siteService->getConductivity($id, $dateFrom, $dateTo));
    }

    /**
     * Shows UDose site Nutrient Usages Summary
     *
     *
     * @OA\Get(
     *     path="/api/udose-sites/{id}/nutrient-usage",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="UDose Site Id",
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
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="data", type="object",
     *                   @OA\Property(property="nutrient",type="array",@OA\Items(type="object")),
     *                   @OA\Property(property="site", type="array", @OA\Items(type="object")),
     *               )
     *        )
     *      ),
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
    public function nutrientUsage(Request $request, $id): JsonResponse
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->responseOk($this->siteService->getNutrientUsageSummary($id, $dateFrom, $dateTo));
    }

    /**
     * @return mixed
     */

    /**
     * Shows UDose site hour records
     *
     *
     * @OA\Get(
     *     path="/api/udose-sites/{id}/udose-record-hours",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="UDose Site Id",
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
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="data", type="object",
     *                   @OA\Property(property="hours",type="array",@OA\Items(type="object")),
     *                   @OA\Property(property="site", type="array", @OA\Items(type="object")),
     *               )
     *        )
     *      ),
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
    public function udoseRecordHours(Request $request, $id): JsonResponse
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->responseOk($this->siteService->getUDoseRecordHour($id, $dateFrom, $dateTo));
    }

    /**
     * Get Udose Record Setting
     *
     * @OA\Get (
     *     path="/api/udose-sites/{id}/udose-record-settings",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *             @OA\Property (property="status", type="string", description="Status", title="Status"),
     *             @OA\Property (property="message", type="string", description="Message", title="Message"),
     *             @OA\Property (property="data", type="object",
     *
     *                )
     *         )
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function uDoseSettings(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->siteService->getUDoseSetting($id));
    }

    /**
     * Get Udose Supplement Usage Summary
     *
     * @OA\Get (
     *     path="/api/udose-sites/{id}/supplement-usage-summary",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *           @OA\JsonContent(
     *
     *              @OA\Property (property="status", type="string", description="Status", title="Status"),
     *              @OA\Property (property="message", type="string", description="Message", title="Message"),
     *              @OA\Property (property="data", type="object",
     *
     *                 )
     *          )
     *     ),
     *    ),
     *
     * @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function supplementUsageForecast(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->siteService->suppUsageForecast($id));
    }

    /**
     * UDoseSite dashboard api
     *
     * @OA\Get (
     *     path="/api/kpis/dashboard/udose-sites",
     *     tags={"Kpi"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *          name="as_of_date_from",
     *          description="date from",
     *          in="query",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="string",
     *              format="date"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *           name="as_of_date_to",
     *           description="date to",
     *           in="query",
     *           required=true,
     *
     *           @OA\Schema(
     *               type="string",
     *               format="date"
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *           name="credit_type",
     *           description="credit type",
     *           in="query",
     *           required=true,
     *
     *           @OA\Schema(
     *               type="string"
     *           ),
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\Attachable()
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function kpis(UDoseSiteKpiRequest $request)
    {
        return $this->responseOk($this->siteService->kpi(
            $request->input('as_of_date_from'),
            $request->input('as_of_date_to'),
            $request->input('credit_type'))
        );
    }

    /**
     * @OA\GET(
     *     path="/api/udose-sites/{id}/health-checks",
     *     tags={"UDose Site"},
     *     description="Shows UDose site health check",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", description="Status", example="ok"),
     *             @OA\Property(property="message", type="string", description="Message", example="Operation Successful"),
     *             @OA\Property(property="body", type="object",
     *                 @OA\Property(property="id", type="integer", description="Site ID", example="1"),
     *                 @OA\Property(property="alarm_message", type="string", description="Alarm Message", example="Stopped"),
     *                 @OA\Property(property="latest_site_health_check_result", type="object",
     *                     @OA\Property(property="site_id", type="integer", description="Site ID", example="1"),
     *                     @OA\Property(property="health_status", type="string", example="Warning"),
     *                     @OA\Property(property="health_message", type="array",
     *
     *                         @OA\Items(type="string", example="Doser is Stopped"),
     *                     ),
     *
     *                     @OA\Property(property="created_at", type="string", example="2021-01-01 00:00:00"),
     *                     @OA\Property(property="updated_at", type="string", example="2021-01-01 00:00:00"),
     *                 ),
     *             ),
     *         ),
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Internal Server Error"
     *     ),
     * )
     */
    public function showHealthCheck(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->siteService->showHealthCheck($id));
    }

    /**
     * @throws CustomException
     *
     * @OA\Post(
     *     path="/api/udose-sites/{id}/health-check-settings",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/HealthCheckSettingsRequest")
     *     ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_CREATED,
     *          description="Successful",
     *
     *          @OA\JsonContent(
     *
     *              @OA\Property(property="status", type="string", example="ok"),
     *              @OA\Property(property="message", type="string", example="Operation Successful"),
     *              @OA\Property(property="body", type="object",
     *                  @OA\Property(property="id", type="integer", example=200),
     *                  @OA\Property(property="alarm_message", type="string", nullable=true, example=null),
     *                  @OA\Property(property="health_check_configuration", type="object",
     *                      @OA\Property(property="id", type="integer", example=141),
     *                      @OA\Property(property="site_id", type="integer", example=200),
     *                      @OA\Property(property="checking_enabled", type="boolean", example=true),
     *                      @OA\Property(property="configuration", type="object",
     *                          @OA\Property(property="tank_level", type="boolean", example=true),
     *                          @OA\Property(property="tank_level_threshold", type="string", example="10"),
     *                          @OA\Property(property="water_flow", type="boolean", example=false),
     *                          @OA\Property(property="water_flow_threshold_hours", type="string", example="10")
     *                      ),
     *                      @OA\Property(property="created_at", type="string", format="date-time", example="2022-11-21T01:22:35.000000Z"),
     *                      @OA\Property(property="updated_at", type="string", format="date-time", example="2022-11-22T22:56:51.000000Z")
     *                  )
     *              )
     *          )
     *      ),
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
     */
    public function storeHealthCheckSettings(HealthCheckSettingsRequest $request, int $id): JsonResponse
    {
        $requestDTO = (new HealthCheckSettingsDTO)->fromRequest($request);

        return $this->responseCreated($this->siteService->storeHealthCheckSettings($id, $requestDTO));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-sites/{id}/health-check-settings",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_OK,
     *          description="Successful",
     *
     *          @OA\JsonContent(
     *
     *              @OA\Property(property="status", type="string", example="ok"),
     *              @OA\Property(property="message", type="string", example="Operation Successful"),
     *              @OA\Property(property="body", type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="health_check_configuration", type="object",
     *                      @OA\Property(property="id", type="integer", example=141),
     *                      @OA\Property(property="site_id", type="integer", example=1),
     *                      @OA\Property(property="checking_enabled", type="boolean", example=true),
     *                      @OA\Property(property="configuration", type="object",
     *                          @OA\Property(property="tank_level", type="boolean", example=true),
     *                          @OA\Property(property="tank_level_threshold", type="string", example="10"),
     *                          @OA\Property(property="water_flow", type="boolean", example=false),
     *                          @OA\Property(property="water_flow_threshold_hours", type="string", example="10")
     *                      ),
     *                      @OA\Property(property="created_at", type="string", format="date-time", example="2022-11-21T01:22:35.000000Z"),
     *                      @OA\Property(property="updated_at", type="string", format="date-time", example="2022-11-22T22:56:51.000000Z")
     *                  )
     *              )
     *          )
     *      ),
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
     */
    public function showHealthCheckSettings(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->siteService->showHealthCheckSettings((int) $id));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-sites/{id}/site-follow-ups",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_OK,
     *          description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteFollowUpListResource")
     *      ),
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
     */
    public function siteFollowUps(Request $request, $id): JsonResponse
    {
        return $this->responsePaginate($this->siteService->siteFollowUps($request, (int) $id));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-sites/{id}/site-follow-ups/{followUpId}",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *          @OA\Parameter(
     *          name="followUpId",
     *          in="path",
     *          description="Follow Up Id",
     *
     *          @OA\Schema(
     *              type="numeric"
     *          ),
     *       ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_OK,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/SiteFollowUpResources")
     *
     *      ),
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
     */
    public function siteFollowUpDetails(Request $request, $id, $followUpId): JsonResponse
    {
        return $this->responseOk($this->siteService->siteFollowUpDetails((int) $id, (int) $followUpId));
    }

    /**
     * UDoseSite dashboard api
     *
     * @OA\Get (
     *     path="/api/dashboard/udose-sites",
     *     tags={"Dashboard"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *          name="search",
     *          description="Search",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="string"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *          name="filters",
     *          description="Filters",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="array",
     *              items= @OA\Items(type="object", properties={
     *
     *                  @OA\Property(property="key", type="string"),
     *                  @OA\Property(property="value", type="string"),
     *              })
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *          name="customer_property_id",
     *          description="Customer Property Id",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="integer"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *          name="region_id",
     *          description="Region Id",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="integer"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *           name="assigned_to_me",
     *           description="Filter by Assigned to me",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="bool"
     *           ),
     *       ),
     *
     *      @OA\Parameter (
     *          name="sort_by",
     *          description="Sort By",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="string"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *          name="sort_direction",
     *          description="Sorting Direction",
     *          in="query",
     *
     *          @OA\Schema(
     *              type="string",
     *              enum={"ASC", "DESC"}
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\Attachable()
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function dashboard(UDoseSiteDashboardListRequest $request): JsonResponse
    {
        return $this->responsePaginate($this->siteService->dashboardList($request->toDTO()));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-sites/{id}/service-logs",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_OK,
     *          description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ServiceLogListResource")
     *      ),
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
     */
    public function serviceLogs(Request $request, $id): JsonResponse
    {
        return $this->responsePaginate($this->siteService->serviceLogs($request, (int) $id));
    }

    /**
     * @OA\Get(
     *     path="/api/udose-sites/{id}/service-logs/{serviceLogId}",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site Id",
     *
     *         @OA\Schema(
     *             type="numeric"
     *         ),
     *      ),
     *
     *          @OA\Parameter(
     *          name="serviceLogId",
     *          in="path",
     *          description="Service Log Id",
     *
     *          @OA\Schema(
     *              type="numeric"
     *          ),
     *       ),
     *
     *          @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_OK,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ServiceLogResource")
     *
     *      ),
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
     */
    public function serviceLogDetails(Request $request, $id, $serviceLogId): JsonResponse
    {
        return $this->responseOk($this->siteService->serviceLogDetails($request, (int) $id, (int) $serviceLogId));
    }
}
