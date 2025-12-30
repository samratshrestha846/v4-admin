<?php

namespace App\Repositories\Dashboard;

use App\Constants\Constants;
use App\Constants\Status;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\Site;
use Modules\Site\Models\UdoseRecordTwentyFourHour;
use Modules\Site\Repositories\Site\V1\SiteInterface;
use Modules\Site\Repositories\UdoseFeedAnalysis\UdoseFeedAnalysisInterface;

/**
 * @DashboardService
 */
class DashboardService
{
    public function __construct(
        protected UdoseFeedAnalysisInterface $udoseFeedAnalysis,
        protected SiteInterface $siteRepository
    ) {}

    public function customerDashboardAnalytics(Request $request): ?array
    {
        $response = null;
        $authUser = Auth::user();
        $fromDate = Carbon::now()->subMonths(6)->startOfDay()->toDateTimeString();

        if ($authUser->isCustomer()) {
            if ($request->has('customer_property_id')) {
                $response = $this->getAnalyticsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
            } else {
                $customer = $authUser->customer;
                $response = $this->getAnalyticsForCustomer($customer, $fromDate);
            }
        } elseif ($authUser->isStationManager()) {
            if (! CustomerProperty::query()->where('id', $request->get('customer_property_id'))->exists()) {
                return null;
            }
            $response = $this->getAnalyticsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
        } elseif ($authUser->isDITMember()) {
            if ($request->has('customer_id')) {
                /** @var Customer $customer */
                $customer = Customer::query()->with('customerProperties.sites')->find($request->get('customer_id'));
                $response = $this->getAnalyticsForCustomer($customer, $fromDate);
            }

            if ($request->has('customer_property_id')) {
                $response = $this->getAnalyticsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
            }
        }

        return $response;
    }

    public function getAnalyticsByCustomerPropertyId($customer_property_id, $fromDate): array
    {
        $siteIds = Site::query()->where('customer_property_id', $customer_property_id)->pluck('id');

        return $this->getAnalyticsForStationManagers($siteIds, $fromDate);
    }

    public function getAnalyticsForStationManagers($siteIds, $fromDate): array
    {
        $feedAnalysis = $this->udoseFeedAnalysis->stationManagerFeedAnalysisQuery($siteIds, $fromDate);
        $response['daily_avg_nutrient_consumption'] = $this->getNutritionAverages($feedAnalysis);
        $response['daily_avg_cost_per_head'] = $this->getDailyAverageCostPerHead($feedAnalysis);
        $response['daily_avg_supplement_intake'] = $this->averageSupplementIntake($feedAnalysis);

        return $response;
    }

    public function getNutritionAverages($feedAnalysis): array
    {
        $nutrientKeys = ['sulphur', 'nitrogen', 'phosphorus', 'crude_protein', 'urea_equivalent'];
        $nutrients = array_fill_keys($nutrientKeys, 0);

        foreach ($feedAnalysis as $row) {
            foreach ($row->breakdowns as $groupData) {
                foreach ($nutrientKeys as $key) {
                    $nutrients[$key] += $groupData->$key ?? 0;
                }
            }
        }

        $feedCount = $feedAnalysis->count();

        if ($feedCount > 0) {
            $nutrients = array_map(function ($value) use ($feedCount) {
                return roundTwo($value / $feedCount);
            }, $nutrients);
        }

        return $nutrients;
    }

    public function getDailyAverageCostPerHead($feedAnalysis): ?float
    {
        $supplementCosts = [];
        $supplementCounts = [];

        foreach ($feedAnalysis as $row) {
            if ($row->cost_breakdowns) {
                foreach ($row->cost_breakdowns as $supplement => $details) {
                    if (isset($details->cost_per_head) && $details->cost_per_head > 0) {
                        if (! isset($supplementCosts[$supplement])) {
                            $supplementCosts[$supplement] = 0;
                            $supplementCounts[$supplement] = 0;
                        }
                        $supplementCosts[$supplement] += $details->cost_per_head;
                        $supplementCounts[$supplement]++;
                    }
                }
            }
        }

        $totalAverageCost = 0;
        $validSupplements = 0;

        foreach ($supplementCosts as $supplement => $totalCost) {
            $averageCost = $totalCost / $supplementCounts[$supplement];
            $totalAverageCost += $averageCost;
            $validSupplements++;
        }

        return $validSupplements > 0 ? roundTwo($totalAverageCost) : null;
    }

    public function averageSupplementIntake($feedAnalysis): array
    {
        $feedAnalysis->load(['siteSupplement.supplement', 'udoseTwentyFourHour']);

        $groupedFeedAnalysis = [];
        if ($feedAnalysis->isNotEmpty()) {
            $groupedFeedAnalysis = $feedAnalysis->groupBy('siteSupplement.supplement.name');
        }
        $averageNutrientFlow = [];
        foreach ($groupedFeedAnalysis as $key => $value) {
            $averageNutrientFlow[] = [
                'supplement_name' => $key,
                'avg_daily_intake' => roundTwo(($value->avg('udoseTwentyFourHour.nutrient_flow') / 1000)),
            ];
        }

        return $averageNutrientFlow;
    }

    public function getAnalyticsForCustomer(Customer $customer, string $fromDate): array
    {
        $feedAnalysis = $this->udoseFeedAnalysis->customerFeedAnalysisQuery($customer, $fromDate);
        $response['daily_avg_nutrient_consumption'] = $this->getNutritionAverages($feedAnalysis);
        $response['daily_avg_cost_per_head'] = $this->getDailyAverageCostPerHead($feedAnalysis);
        $response['daily_avg_supplement_intake'] = $this->averageSupplementIntake($feedAnalysis);
        $properties = $customer->customerProperties;
        $feedAnalysisByProperties = [];
        foreach ($properties as $property) {
            $siteIds = $property->sites()->pluck('id');
            $siteFeedAnalysis = $feedAnalysis->whereIn('site_id', $siteIds);

            if (($siteFeedAnalysis->isNotEmpty())) {
                $feedAnalysisByProperties[] = [
                    'property_id' => $property->id,
                    'property_name' => $property->name,
                    'avg_nutrient_consumption' => $this->getNutritionAverages($siteFeedAnalysis),
                    'avg_cost_per_head' => $this->getDailyAverageCostPerHead($siteFeedAnalysis),
                ];
            }
        }
        $response['daily_avg_breakdown_by_properties'] = $feedAnalysisByProperties;

        return $response;
    }

    public function dashboardCounts(Request $request): ?array
    {
        $response = null;
        $authUser = Auth::user();
        $fromDate = Carbon::now()->subDays(7)->startOfDay()->toDateTimeString();
        if ($authUser->isCustomer()) {
            if ($request->has('customer_property_id')) {
                $response = $this->getCountsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
            } else {
                $customer = $authUser->customer;
                $response = $this->getCountsForCustomer($customer, $fromDate);
            }
        } elseif ($authUser->isStationManager()) {
            if (! CustomerProperty::query()->where('id', $request->get('customer_property_id'))->exists()) {
                return null;
            }
            $response = $this->getCountsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
        } elseif ($authUser->isDITMember()) {
            if ($request->has('customer_id')) {
                /** @var Customer $customer */
                $customer = Customer::query()->with('customerProperties.sites')->find($request->get('customer_id'));
                $response = $this->getCountsForCustomer($customer, $fromDate);
            }

            if ($request->has('customer_property_id')) {
                $response = $this->getCountsByCustomerPropertyId($request->get('customer_property_id'), $fromDate);
            }
        }

        return $response;
    }

    public function getCountsByCustomerPropertyId($customer_property_id, $fromDate): array
    {
        $siteIds = Site::query()->where('customer_property_id', $customer_property_id)->pluck('id');

        return $this->getCountsForStationManager($siteIds, $fromDate);
    }

    public function getCountsForStationManager($siteIds, $fromDate): array
    {
        $feedAnalysis = $this->udoseFeedAnalysis->stationManagerFeedAnalysisQuery($siteIds, $fromDate,
            ['udoseTwentyFourHour']);

        return $this->getCounts($siteIds, $feedAnalysis);
    }

    public function getCounts($siteIds, $feedAnalysis): array
    {
        $response = [];
        $response['total_sites'] = $this->siteRepository->getTotalActiveCount($siteIds);
        $response['alarmed_sites'] = $this->siteRepository->getCountByDoserStatus('alarmed', $siteIds);
        $response['running_sites'] = $this->siteRepository->getCountByDoserStatus('running', $siteIds);
        $response['stopped_sites'] = $this->siteRepository->getCountByDoserStatus('stopped', $siteIds);
        $response['livestock_equivalent'] = $this->livestockCount($feedAnalysis);

        return $response;
    }

    protected function livestockCount($feedAnalysis): int
    {
        return (int) $feedAnalysis->groupBy('site_id')->map(fn ($group) => $group->avg('livestock_count'))->sum();
    }

    public function getCountsForCustomer($customer, $fromDate): array
    {
        $siteIds = [];
        if ($customer->customerProperties) {
            foreach ($customer->customerProperties as $property) {
                $siteIds = array_merge($siteIds, array_column($property->sites->toArray(), 'id'));
            }
        }
        $feedAnalysis = $this->udoseFeedAnalysis->customerFeedAnalysisQuery($customer, $fromDate,
            ['udoseTwentyFourHour']);
        $response = $this->getCounts($siteIds, $feedAnalysis);
        $response['total_properties'] = $customer->customerProperties->count();

        return $response;
    }

    public function siteLocations(Request $request): mixed
    {
        $authUser = Auth::user();
        $fromDate = Carbon::now()->subDays(7)->startOfDay()->toDateTimeString();
        $siteIds = [];

        if ($authUser->isCustomer()) {
            $customer = $authUser->customer;
            $siteIds = $this->siteRepository->getSiteIds($customer, $request->input('customer_property_id', null));

            if ($request->has('customer_property_id')) {
                $siteIds = $this->siteRepository->getSiteIds(null, $request->input('customer_property_id'));
            }
        } elseif ($authUser->isStationManager()) {
            $siteIds = $this->siteRepository->getSiteIds(null, $request->input('customer_property_id'));
        } elseif ($authUser->isDITMember()) {
            $siteIds = $this->siteRepository->getSiteIds();
            if ($request->has('customer_id')) {
                $customer = Customer::with('customerProperties.sites')->find($request->input('customer_id'));
                $siteIds = $this->siteRepository->getSiteIds($customer, null);
            }

            if ($request->has('customer_property_id')) {
                $siteIds = $this->siteRepository->getSiteIds(null, $request->input('customer_property_id'));
            }
        }
        $sites = $this->siteRepository->getSiteDetailBySiteIds($siteIds, $fromDate,
            $request->has('customer_property_id'));

        return $this->mapSiteDatas($sites, $fromDate);
    }

    public function mapSiteDatas($sites)
    {
        return $sites->map(function ($site) {
            $averageWaterFlow = optional($site->udoseRecordTwentyFourHours)->avg('water_flow');
            $averageNutrientFlow = optional($site->udoseRecordTwentyFourHours)->avg('nutrient_flow');

            return [
                'site_id' => $site->id,
                'name' => $site->name,
                'latitude' => optional($site->location)->latitude,
                'longitude' => optional($site->location)->longitude,
                'status' => $site->is_alarmed ? $site->alarmMessage() :
                    ($site->is_running ? Constants::COMMUNICATION_STATUS_RUNNING : Constants::COMMUNICATION_STATUS_STOPPED),
                'last_communicated' => $site->communicated_at,
                'tank_level_percent' => optional($site->latestFourHour)->tank_level_percent,
                'nutrient_tank_level' => optional($site->latestFourHour)->nutrient_tank_level,
                'average_water_flow' => $averageWaterFlow !== null ? roundTwo($averageWaterFlow) : $averageWaterFlow,
                'average_nutrient_flow' => $averageNutrientFlow !== null ? roundTwo($averageNutrientFlow) : $averageNutrientFlow,
            ];
        })->toArray();
    }

    public function getDashboardCounts(): array
    {
        return [
            'total_sites' => $this->getTotalActiveSites(),
            'avg_water_flow' => $this->siteRepository->getUdoseRecordTwentyFourRecords(),
            'avg_nutrient_flow' => $this->siteRepository->getUdoseRecordTwentyFourRecords('nutrient_flow'),
            'total_customer_properties' => $this->getTotalCustomerProperties(),
            'livestock_count' => $this->getLivestockCount(),
        ];
    }

    private function getTotalActiveSites(): int
    {
        return Site::where('status', Status::ACTIVE)->count();
    }

    private function getTotalCustomerProperties(): int
    {
        return CustomerProperty::query()
            ->where(CustomerPropertyColumnConstant::IS_ACTIVE, Status::ACTIVE)
            ->count();
    }

    private function getLivestockCount(): int
    {
        $records = UdoSeRecordTwentyFourHour::with('site')
            ->whereHas('site', function ($query) {
                $query->where('status', '!=', 2);
            })
            ->whereDate('created_at', '>', now()->subDays(7))
            ->get()
            ->groupBy(fn ($record) => $record->created_at->toDateString());

        $dailyWaterTotals = $records->map(fn ($daily) => $daily->sum('water_flow'));

        $averageWater = $dailyWaterTotals->avg() ?? 0;

        return (int) ceil($averageWater / 30);
    }
}
