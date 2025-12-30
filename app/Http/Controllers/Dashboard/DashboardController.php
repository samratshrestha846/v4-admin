<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Repositories\Dashboard\DashboardService;
use App\Traits\ResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Device\Models\Device;
use Modules\Site\Models\Site;

/**
 * @DashboardController
 */
class DashboardController extends Controller
{
    use ResponseTrait;

    public function __construct(protected DashboardService $dashboardService) {}

    /**
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $totalSiteCount = Site::where('status', 1)->count();
        $totalAlarmedSites = Site::where('status', 1)->where('is_alarmed', 1)->count();
        $totalStoppedSites = Site::where('status', 1)->where('is_running', 0)->where('is_alarmed', 0)->count();
        $totalRunningSites = Site::where('status', 1)->where('is_running', 1)->count();
        $customerCount = Customer::count();
        $deviceCount = Device::count();
        $propertiesCount = CustomerProperty::count();

        $dailyRecords = DB::table('udose_record_twenty_four_hours')
            ->join('sites', 'sites.id', '=', 'udose_record_twenty_four_hours.site_id')
            ->selectRaw('DATE(udose_record_twenty_four_hours.created_at) as created_date, sum(water_flow) as total_water, sum(nutrient_flow) as total_nutrient')
            ->whereDate('udose_record_twenty_four_hours.created_at', '>', Carbon::now()->subDays(7))
            ->where('sites.status', '!=', 2)
            ->groupBy('created_date')->get();

        return $this->responseOk([
            'sites_count' => $totalSiteCount,
            'alarmed_sites' => $totalAlarmedSites,
            'stopped_sites' => $totalStoppedSites,
            'running_sites' => $totalRunningSites,
            'customer_count' => $customerCount,
            'devices_count' => $deviceCount,
            'properties_count' => $propertiesCount,
            'livestock_equivalent' => ceil($dailyRecords->avg('total_water') / 30),
            'total_water_flow' => ceil($dailyRecords->sum('total_water') / 1000),
            'total_nutrient_flow' => ceil($dailyRecords->sum('total_nutrient') / 1000),
            'daily_records' => [
                'water_flow' => $dailyRecords->pluck('total_water'),
                'nutrient_flow' => $dailyRecords->pluck('total_nutrient'),
                'date' => $dailyRecords->pluck('created_date'),
            ],

        ]);
    }

    /**
     * @return JsonResponse
     */

    /**
     * Get Nutrient Analytics
     *
     * @OA\Get(
     *     path="/api/customer/dashboard/cost-nutrient-analytics",
     *     tags={"Dashboard"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="customer_id",
     *         in="query",
     *         description="ID of the customer",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         in="query",
     *         description="ID of the customer's property",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *      response=500,
     *      description="Server Error"
     *     ),
     * )
     */
    public function customerDashboard(Request $request)
    {
        return $this->responseOk($this->dashboardService->customerDashboardAnalytics($request));
    }

    /**
     * @return JsonResponse
     */

    /**
     * Get Dashboard Counts
     *
     * @OA\Get(
     *     path="/api/customer/dashboard/counts",
     *     tags={"Dashboard"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="customer_id",
     *         in="query",
     *         description="ID of the customer",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         in="query",
     *         description="ID of the customer's property",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *      response=500,
     *      description="Server Error"
     *     ),
     * )
     */
    public function dashboardCounts(Request $request)
    {
        return $this->responseOk($this->dashboardService->dashboardCounts($request));
    }

    /**
     * Get Site Locations
     *
     * @OA\Get(
     *     path="/api/customer/site-locations",
     *     tags={"Dashboard"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="customer_id",
     *         in="query",
     *         description="ID of the customer",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         in="query",
     *         description="ID of the customer's property",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *      response=500,
     *      description="Server Error"
     *     ),
     * )
     */
    public function siteLocations(Request $request): JsonResponse
    {
        return $this->responseOk($this->dashboardService->siteLocations($request));
    }

    /**
     *  Count KPI for Dashboard
     *
     * @OA\Get(
     *     path="/api/kpis/dashboard/counts",
     *     tags={"Dashboard"},
     *     security={{"bearer":{}}},
     *     summary="Get Dashboard Counts",
     *     description="Get counts for various dashboard metrics.",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="total_sites", type="integer"),
     *             @OA\Property(property="total_water_flow", type="integer"),
     *             @OA\Property(property="total_nutrient_flow", type="integer"),
     *             @OA\Property(property="total_customer_properties", type="integer"),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *     ),
     * )
     */
    public function getDashboardCounts(Request $request): JsonResponse
    {
        return $this->responseOk($this->dashboardService->getDashboardCounts());
    }
}
