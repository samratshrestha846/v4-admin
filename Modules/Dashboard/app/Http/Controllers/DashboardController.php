<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\CustomerProperty\CustomerPropertyRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Device\Services\DeviceRequestService;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordSettingRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepositoryInterface;

class DashboardController extends Controller
{
    use ResponseHelper;

    public function __construct(
        private DeviceRequestService $deviceRequestService,
        private UDoseSiteRepositoryInterface $siteRepository,
        private CustomerPropertyRepositoryInterface $customerPropertyRepository,
        private UDoseTwentyFourHourlyRepositoryInterface $doseTwentyFourHourlyRepository,
        private UDoseRecordSettingRepositoryInterface $doseRecordSettingRepository,
    ) {}

    public function unifiedDashboard(Request $request): JsonResponse
    {

        return $this->responseOk([
            'device_info' => $this->deviceRequestService->getDeviceCounts(),
            'customer_count' => Customer::where(CustomerColumnConstant::IS_ACTIVE, true)->count(),
            'customer_property_count' => $this->customerPropertyRepository->count(function ($query) {
                $query->where(CustomerColumnConstant::IS_ACTIVE, true);
            }),
            'site_count' => $this->siteRepository->count(function ($query) {
                $query->where(SiteColumnConstant::STATUS, 1);
            }),
            'number_live_stock' => $this->doseRecordSettingRepository->getLiveStockCount(),
            'total_water_flow' => $this->doseTwentyFourHourlyRepository->sum('water_flow', function ($query) {
                $query->where('message_date', '>=', Carbon::now()->subDays(14));
            }),
            'total_nutrient_flow' => $this->doseTwentyFourHourlyRepository->sum('nutrient_flow', function ($query) {
                $query->where('message_date', '>=', Carbon::now()->subDays(14));
            }) / 1000,
            'udose_count' => $this->siteRepository->count(function ($query) {
                $query->where(SiteColumnConstant::STATUS, 1)
                    ->where(SiteColumnConstant::INSTALLATION_TYPE, Constants::CONFIGURATION_UDOSE);
            }),
        ]);
    }
}
