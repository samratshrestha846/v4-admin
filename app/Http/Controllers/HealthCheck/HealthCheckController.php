<?php

namespace App\Http\Controllers\HealthCheck;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\HealthCheck\HealthCheckListDTO;
use App\Http\Requests\HealthCheck\HealthCheckListRequest;
use App\Http\Requests\HealthCheck\HealthCheckSettingsRequest;
use App\Models\HealthCheckConfiguration;
use App\Repositories\HealthCheck\HealthCheckRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Site\Models\SiteHealthCheckResult;
use OpenApi\Annotations as OA;

/**
 * @HealthCheckController
 */
class HealthCheckController extends Controller
{
    use ResponseHelper;

    public function __construct(protected HealthCheckRequestService $healthCheckRequestService) {}

    /**
     * Show Health Check detail
     *
     * @OA\Get (
     *     path="/api/sites/health-checks/{id}",
     *     tags={"Health Check"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a Site",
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
     *     @OA\JsonContent(ref="#/components/schemas/HealthCheckResultResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request, $id)
    {
        $siteHealth = SiteHealthCheckResult::where('site_id', $id)->latest()->first();

        return $this->responseOk($siteHealth);
    }

    /**
     * @return JsonResponse
     */
    /**
     * List Health check results
     *
     * @OA\Get (
     *     path="/api/health-checks/summary",
     *     tags={"Health Check"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="property_id",
     *     in="path",
     *     description="ID of a Property",
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="search",
     *     in="query",
     *     description="Search Key",
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/HealthCheckResultListResource")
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
     * )
     */
    public function results(HealthCheckListRequest $request)
    {
        $requestDTO = new HealthCheckListDTO(
            (int) $request->input('page_size'),
            $request->input('search'),
            (int) $request->input('property_id')
        );

        return $this->responsePaginate($this->healthCheckRequestService->getList($requestDTO));
    }

    /**
     * @return JsonResponse
     */
    /**
     * Update health check configuration setting
     *
     * @OA\Post(
     *     path="/api/sites/health-check-settings/{id}",
     *     tags={"Health Check"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="checking_enabled",
     *      description="Enter HealthCheckup Enabled",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="boolean"
     *          ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="tank_level",
     *      description="Enter Tank Level",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="boolean"
     *          ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="tank_level_threshold",
     *      description="Enter Tank Level Threshold",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="numeric"
     *          ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="water_flow",
     *      description="Enter Water Flow",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="boolean"
     *          ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="water_flow_threshold_hours",
     *      description="Enter Water Flow Threshold Hours",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="numeric"
     *          ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function store(HealthCheckSettingsRequest $request, $id)
    {
        $attributes['checking_enabled'] = $request->get('checking_enabled');
        $attributes['configuration'] = ([
            'tank_level' => $request->get('tank_level'),
            'tank_level_threshold' => $request->get('tank_level_threshold'),
            'water_flow' => $request->get('water_flow'),
            'water_flow_threshold_hours' => $request->get('water_flow_threshold_hours'),
            'water_leak' => $request->get('water_leak'),
            'max_water_flow_limit' => $request->get('max_water_flow_limit'),
            'max_water_flow_limit_hrs' => $request->get('max_water_flow_limit_hrs'),
        ]);

        return $this->responseOk($this->healthCheckRequestService->updateOrCreateRecord($id, $attributes));
    }

    /**
     * @return JsonResponse
     */
    /**
     * Show Health Check Configuration detail
     *
     * @OA\Get (
     *     path="/api/sites/health-check-settings/{id}",
     *     tags={"Health Check"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a Site",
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
     *      @OA\JsonContent(ref="#/components/schemas/HealthCheckSettingResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function show(Request $request, $id)
    {
        $healthCheckConfiguration = HealthCheckConfiguration::where('site_id', $id)->first();

        return $this->responseOk($healthCheckConfiguration);
    }
}
