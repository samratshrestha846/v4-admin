<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Services;

use App\Constants\DBTables;
use App\Repositories\CustomerProperty\CustomerPropertyRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Pagination\Paginator;
use Modules\CarbonCredit\Http\Requests\CarbonCredit\CarbonCreditPerformerListDTO;
use Modules\CarbonCredit\Http\Resources\CarbonCreditClaim\CarbonCreditClaimResource;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditColumnConstant;
use Modules\CarbonCredit\Repositories\CarbonCredit\CarbonCreditRepositoryInterface;
use Modules\CarbonCredit\Repositories\CarbonCreditClaimRepositoryInterface;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\Site;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepositoryInterface;

class CarbonCreditRequestService extends BaseRequestService
{
    public function __construct(
        public readonly CarbonCreditRepositoryInterface $repository,
        public readonly UDoseTwentyFourHourlyRepositoryInterface $doseTwentyFourHourlyRepository,
        public readonly CustomerPropertyRepositoryInterface $customerPropertyRepository,
        public readonly UDoseSiteRepositoryInterface $udoseSiteRepository,
        public readonly CarbonCreditClaimRepositoryInterface $claimRepository,
    ) {
        $this->jsonResource = new CarbonCreditClaimResource([]);
    }

    public function topSitePerformer(CarbonCreditPerformerListDTO $carbonCreditPerformerListDTO): LengthAwarePaginator
    {
        /** @var Collection $carbonCredits */
        $carbonCredits = $this->repository->getAggregatedValuesBySite(
            $carbonCreditPerformerListDTO->pageSize,
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $builder->betweenDates($carbonCreditPerformerListDTO->dateFrom, $carbonCreditPerformerListDTO->dateTo)
                    ->customerPropertyId($carbonCreditPerformerListDTO->customerPropertyId)
                    ->customerId($carbonCreditPerformerListDTO->customerId)
                    ->with('site.customerProperty.customer');

            }
        );

        $carbonCreditTrends = $this->repository->getAggregatedValuesBySiteIds(
            /** @var Collection $carbonCredits */
            $carbonCredits->pluck('site_id')->toArray(),
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $dates = $carbonCreditPerformerListDTO->getTrendDates();
                $builder->betweenDates($dates[0], $dates[1]);
            }
        );

        /** @var array $carbonCreditItems */
        $carbonCreditItems = $carbonCredits->items();

        $supplements = $this->getSupplementsBySiteIdsAndDates($carbonCredits->pluck('site_id')->toArray(), $carbonCreditPerformerListDTO->dateFrom, $carbonCreditPerformerListDTO->dateTo);

        /** @var object $carbonCreditItem */
        foreach ($carbonCreditItems as $carbonCreditItem) {
            $carbonCreditItem->trendItem = $carbonCreditTrends->where('site_id', $carbonCreditItem->site_id)->first();
            $carbonCreditItem->supplements = $supplements->where('site_id', $carbonCreditItem->site_id)->values();
        }

        /** @var AbstractPaginator $carbonCredits */
        $carbonCredits->setCollection(collect($carbonCreditItems));

        /** @var LengthAwarePaginator $carbonCredits */
        return $carbonCredits;
    }

    private function getSupplementsBySiteIdsAndDates(array $siteIds, $dateFrom = null, $dateTo = null): Collection
    {
        $query = UdoseRecordSetting::whereIn('site_id', $siteIds)
            ->select('site_id', 'name', 'slug')
            ->join(DBTables::SUPPLEMENTS, DBTables::SUPPLEMENTS.'.id', '=', DBTables::UDOSE_RECORD_SETTINGS.'.supplement_id')
            ->where('methane_reducing_factor', '>', 0);
        if ($dateFrom && $dateTo) {
            $query->where(DBTables::UDOSE_RECORD_SETTINGS.'.created_at', '>=', $dateFrom)
                ->where(DBTables::UDOSE_RECORD_SETTINGS.'.created_at', '<=', $dateTo);
        }

        return $query->get();

    }

    public function topCustomerPropertyPerformer(CarbonCreditPerformerListDTO $carbonCreditPerformerListDTO
    ): LengthAwarePaginator {
        /** @var Collection $carbonCredits */
        $customerPropertyCarbonCredits = $this->repository->getAggregatedValuesByCustomerProperty(
            $carbonCreditPerformerListDTO->pageSize,
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $builder->betweenDates($carbonCreditPerformerListDTO->dateFrom, $carbonCreditPerformerListDTO->dateTo)
                    ->customerId($carbonCreditPerformerListDTO->customerId);
            }
        );

        $customerPropertyIds = $customerPropertyCarbonCredits->pluck('customer_property_id')->toArray();

        $carbonCreditTrends = $this->repository->getAggregatedValuesByCustomerPropertyIds(
            /** @var Collection $customerPropertyCarbonCredits */
            $customerPropertyIds,
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $dates = $carbonCreditPerformerListDTO->getTrendDates();
                $builder->betweenDates($dates[0], $dates[1]);
            }
        );

        /** @var array $carbonCreditItems */
        $carbonCreditItems = $customerPropertyCarbonCredits->items();
        $customerProperties = $this->customerPropertyRepository->customerPropertiesByIds($customerPropertyIds, function ($query) {
            $query->with('customer')->withCount('sites');
        });
        $supplements = $this->getSupplementsByCustomerPropertyIdsAndDates($customerPropertyCarbonCredits->pluck('customer_property_id')->toArray(), $carbonCreditPerformerListDTO->dateFrom, $carbonCreditPerformerListDTO->dateTo);
        /** @var object $carbonCreditItem */
        foreach ($carbonCreditItems as $carbonCreditItem) {
            $carbonCreditItem->trendItem = $carbonCreditTrends->where('customer_property_id', $carbonCreditItem->customer_property_id)->first();
            $carbonCreditItem->supplements = $supplements->where('customer_property_id', $carbonCreditItem->customer_property_id)->values();
            $carbonCreditItem->customer_property = $customerProperties->where('id', $carbonCreditItem->customer_property_id)->first();
        }
        /** @var AbstractPaginator $carbonCredits */
        $customerPropertyCarbonCredits->setCollection(collect($carbonCreditItems));

        return $customerPropertyCarbonCredits;
    }

    private function getSupplementsByCustomerPropertyIdsAndDates(array $customerPropertyIds, $dateFrom, $dateTo): Collection
    {
        $sites = Site::whereIn(Site::CUSTOMER_PROPERTY_ID, $customerPropertyIds)->get();
        $siteSupplements = $this->getSupplementsBySiteIdsAndDates($sites->pluck('id')->toArray(), $dateFrom, $dateTo);
        $siteSupplements->each(function (object $supplement) use ($sites) {
            $supplement->customer_property_id = $sites->where('id', $supplement->site_id)?->first()?->customer_property_id;
        });

        return $siteSupplements;
    }

    public function topCustomerPerformer(CarbonCreditPerformerListDTO $carbonCreditPerformerListDTO): LengthAwarePaginator
    {

        /** @var Collection $carbonCredits */
        $customerCarbonCredits = $this->repository->getAggregatedValuesByCustomer(
            $carbonCreditPerformerListDTO->pageSize,
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $builder->betweenDates(
                    $carbonCreditPerformerListDTO->dateFrom,
                    $carbonCreditPerformerListDTO->dateTo
                );
            }
        );

        $carbonCreditTrends = $this->repository->getAggregatedValuesByCustomerIds(
            /** @var Collection $customerCarbonCredits */
            $customerCarbonCredits->pluck('customer_id')->toArray(),
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $dates = $carbonCreditPerformerListDTO->getTrendDates();
                $builder->betweenDates($dates[0], $dates[1]);
            }
        );

        /** @var array $carbonCreditItems */
        $carbonCreditItems = $customerCarbonCredits->items();

        $supplements = $this->getSupplementsByCustomerIdsAndDates($customerCarbonCredits->pluck('customer_id')->toArray(), $carbonCreditPerformerListDTO->dateFrom, $carbonCreditPerformerListDTO->dateTo);
        $customers = Customer::whereIn('id', $customerCarbonCredits->pluck('customer_id')->toArray())->withCount('customerProperties')->get();
        /** @var object $carbonCreditItem */
        foreach ($carbonCreditItems as $carbonCreditItem) {
            $carbonCreditItem->trendItem = $carbonCreditTrends->where('customer_id', $carbonCreditItem->customer_id)->first();
            $carbonCreditItem->supplements = $supplements->where('customer_id', $carbonCreditItem->customer_id)->values();
            $carbonCreditItem->customer = $customers->where('id', $carbonCreditItem->customer_id)?->first();
        }
        /** @var Paginator $carbonCredits */
        $customerCarbonCredits->setCollection(collect($carbonCreditItems));

        /** @var LengthAwarePaginator $carbonCredits */
        return $customerCarbonCredits;

    }

    private function getSupplementsByCustomerIdsAndDates(array $customerIds, $dateFrom, $dateTo): Collection
    {
        $customerProperties = CustomerProperty::whereIn(CustomerProperty::CUSTOMER_ID, $customerIds)->get();

        $sites = Site::select('sites.id', 'sites.customer_property_id')
            ->whereIn(Site::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('id')->toArray())
            ->get();

        $supplements = $this->getSupplementsBySiteIdsAndDates($sites->pluck('id')->toArray(), $dateFrom, $dateTo);
        $supplements->each(function (object $supplement) use ($sites, $customerProperties) {
            $supplement->customer_id = $customerProperties->where('customer_property_id', $sites->where('id', $supplement->site_id)?->first()?->customer_property_id)?->first()?->customer_id;
        });

        return $supplements;
    }

    public function getCarbonCreditQuery(CarbonCreditPerformerListDTO $carbonCreditPerformerListDTO): Builder
    {
        return $this->repository->getAllQuery(
            function ($builder) use ($carbonCreditPerformerListDTO) {
                $dates = $carbonCreditPerformerListDTO->getTrendDates();
                $builder->betweenDates($dates[0], $dates[1])
                    ->with('site.customerProperty.Customer');
            });
    }

    public function getCarbonCreditAggregateValues(CarbonCreditPerformerListDTO $listDTO): Collection|Model
    {
        $trendDates = $listDTO->getTrendDates();
        /** @var Collection|object $aggregateValues */
        $aggregateValueArray = $this->repository->getAggregatedValues(function ($query) use ($listDTO) {
            $query->betweenDates($listDTO->dateFrom, $listDTO->dateTo)
                ->customerPropertyId($listDTO->customerPropertyId)
                ->customerId($listDTO->customerId)
                ->siteId($listDTO->siteId);
        });

        $trendAggregateValueArray = $this->repository->getAggregatedValues(function ($query) use ($listDTO, $trendDates) {
            $query->betweenDates($trendDates[0], $trendDates[1])
                ->customerPropertyId($listDTO->customerPropertyId)
                ->customerId($listDTO->customerId)
                ->siteId($listDTO->siteId);
        });

        $aggregateValues = $aggregateValueArray->first();

        $aggregateValues->date_from = $listDTO->dateFrom;
        $aggregateValues->date_to = $listDTO->dateTo;

        $carbonCreditHolders = $this->repository->getCarbonCreditHolderCount(function ($query) use ($listDTO) {
            $query->betweenDates($listDTO->dateFrom, $listDTO->dateTo)
                ->customerPropertyId($listDTO->customerPropertyId)
                ->customerId($listDTO->customerId)
                ->siteId($listDTO->siteId);
        });
        $this->countCarbonCreditHolders($aggregateValues, $carbonCreditHolders, $listDTO);
        $aggregateValues->trend_values = $trendAggregateValueArray->first();

        $aggregateValues->supplements = $this->getSupplementsBySiteIdsAndDates($carbonCreditHolders->pluck('site_id')->toArray(), $listDTO->dateFrom, $listDTO->dateTo);
        $aggregateValues->total_actual_emission = (float) $aggregateValues->total_actual_emission;

        return $aggregateValues;
    }

    private function countCarbonCreditHolders($aggregateValues, $carbonCreditHolders, CarbonCreditPerformerListDTO $listDTO): void
    {
        $customerProperties = $this->customerPropertyRepository->customerPropertiesByIds($carbonCreditHolders->pluck('site_id')->toArray());

        $customers = Customer::whereIn('id', $customerProperties->pluck('customer_id')->toArray());

        $aggregateValues->site_count = $carbonCreditHolders->count();
        $aggregateValues->customer_property_count = $customerProperties->count();
        $aggregateValues->customer_count = $customers->count();
    }

    public function getCarbonCreditAggregateValuesJByAYear(CarbonCreditPerformerListDTO $listDTO): Collection|Model
    {
        /** @var Collection|object $aggregateValues */
        $aggregateValueArray = $this->repository->getAggregatedValues(function ($query) {});

        $aggregateValues = $aggregateValueArray->first();
        $carbonCreditHolders = $this->repository->getCarbonCreditHolderCount(function ($query) {});
        $this->countCarbonCreditHolders($aggregateValues, $carbonCreditHolders, $listDTO);

        $aggregateValues->supplements = $this->getSupplementsBySiteIds($carbonCreditHolders->pluck('site_id')->toArray())->values();

        $aggregateValues->total_actual_emission = (float) $aggregateValues->total_actual_emission;
        $aggregateValues->carbon_credit_claim = (float) $this->claimRepository->getSumOfCarbonClaims();

        return $aggregateValues;
    }

    private function getSupplementsBySiteIds(array $siteIds): Collection
    {
        $query = UdoseRecordSetting::whereIn('site_id', $siteIds)
            ->select('site_id', 'name', 'slug')
            ->join(DBTables::SUPPLEMENTS, DBTables::SUPPLEMENTS.'.id', '=', DBTables::UDOSE_RECORD_SETTINGS.'.supplement_id');

        return $query->get();

    }

    public function getCarbonCreditDetails(Request $request, int $id): array
    {
        $total = $this->repository->getTotalEmissions(
            column: CarbonCreditColumnConstant::ACTUAL_EMISSION,
            closure: function (Builder $builder) use ($id) {
                $builder->where(CarbonCreditColumnConstant::SITE_ID, $id);
            }
        );

        $lastSixMonths = $this->getSumEmissionByDate(id: $id, date: now()->subDays(181)->toDateString());
        $lastThreeMonths = $this->getSumEmissionByDate(id: $id, date: now()->subDays(91)->toDateString());
        $lastMonth = $this->getSumEmissionByDate(id: $id, date: now()->subDays(31)->toDateString());
        $lastSevenDays = $this->getSumEmissionByDate(id: $id, date: now()->subDays(8)->toDateString());

        $baselineEmissionInLastSevenDays = $this->getSumEmissionByDate(id: $id, date: now()->subDays(8)->toDateString(), column: 'baseline_em_calc->result');
        $projectEmissionInLastSevenDays = $this->getSumEmissionByDate(id: $id, date: now()->subDays(8)->toDateString(), column: 'project_emissions->result');

        return [
            'total' => roundTwo($total),
            'last_six_months' => roundTwo($lastSixMonths),
            'last_three_months' => roundTwo($lastThreeMonths),
            'last_month' => roundTwo($lastMonth),
            'last_seven_days' => roundTwo($lastSevenDays),
            'baseline_emission_in_last_seven_days' => roundTwo($baselineEmissionInLastSevenDays),
            'project_emission_in_last_seven_days' => roundTwo($projectEmissionInLastSevenDays),
        ];
    }

    private function getSumEmissionByDate(int $id, string $date, string $column = CarbonCreditColumnConstant::ACTUAL_EMISSION): float|int
    {
        return $this->repository->getTotalEmissions(
            column: $column,
            closure: function (Builder $builder) use ($id, $date) {
                $builder->where(CarbonCreditColumnConstant::SITE_ID, $id)
                    ->where(CarbonCreditColumnConstant::DATE_CALCULATED, '>', $date);
            });
    }
}
