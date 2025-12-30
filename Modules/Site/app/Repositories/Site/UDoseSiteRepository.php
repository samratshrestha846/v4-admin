<?php

namespace Modules\Site\Repositories\Site;

use App\Constants\RoleConstants;
use App\Repositories\BaseDBRepository;
use Carbon\Carbon;
use DivisionByZeroError;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\Site;
use Modules\Site\Models\UDoseSite;

class UDoseSiteRepository extends BaseDBRepository implements UDoseSiteRepositoryInterface
{
    public function getDataForUdoseSummary($id, $dateFrom, $dateTo): mixed
    {
        return $this->model()->newQuery()->select(['id', 'name', 'site_number'])->with([
            'udoseRecordHours' => function ($query) use ($dateFrom, $dateTo) {
                $query->select(
                    'id',
                    'site_id',
                    'water_flow',
                    'nutrient_flow',
                    'message_date',
                    'status_code'
                )->whereBetween('message_date', [$dateFrom, $dateTo])->orderBy('message_date', 'ASC');
            },
            'udoseRecordFourHours' => function ($query) use ($dateFrom, $dateTo) {
                $query->select(
                    'id',
                    'site_id',
                    'message_date',
                    'highest_conductivity',
                    'lowest_conductivity',
                    'nutrient_tank_level',
                    'tank_level_percent'
                )->whereBetween('message_date', [$dateFrom, $dateTo])->orderBy('message_date', 'ASC');
            },
            'health' => function ($query) use ($dateFrom, $dateTo) {
                $query->select('id', 'site_id', 'battery_voltage', 'solar_voltage', 'message_date')->whereBetween(
                    'message_date',
                    [$dateFrom, $dateTo]
                )->orderBy('message_date', 'ASC');
            },
        ])->find($id);
    }

    protected function model(): UDoseSite
    {
        return new UDoseSite;
    }

    public function getById(int $id, array $selectFields = []): Model
    {
        $authUser = Auth::user();
        $model = $this->model();
        if (! empty($selectFields)) {
            $model = $model->query()->select($selectFields);
        } else {
            $model = $model->with([
                'device.stockType',
                'customerProperty.managers' => function ($query) {
                    $query->orderBy('first_name');
                },
                'latestUdoseRecordHour',
                'latestUdoseRecordFourHour',
                'latestUdoseRecordAlarm',
                'latestSetting',
                'siteNotes' => function ($query) {
                    $query->with('user')->orderByDesc('id')->take(3);
                },
                'udoseRecordTwentyFourHours' => function ($query) {
                    $query->select(
                        'id',
                        'site_id',
                        'message_date',
                        'water_flow',
                        'nutrient_flow'
                    )->where(
                        'created_at',
                        '>',
                        Carbon::now()->subDays(7)
                    );
                },
                'customerProperty.region',
                'customerProperty.territoryManagers',
                'customerProperty.customerPropertyManagers',
                'customerProperty.customer',
                'siteSettings',
                'siteAnimalDemographics',
            ]);
        }
        $model = $this->fetchSitesByRole($model, $authUser);

        return $model->findOrFail($id);
    }

    protected function fetchSitesByRole(Builder $model, Authenticatable $authUser): Builder
    {
        /** @var User $authUser */
        if (! $authUser->hasAnyRole([
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER,
            RoleConstants::ROLE_CUSTOMER,
        ])) {
            $customerProperties = $authUser->customerProperties;
            if ($customerProperties->count() > 0) {
                $model->whereIn('customer_property_id', $customerProperties->pluck('id')->toArray());
            }
        }

        if ($authUser->hasRole(RoleConstants::ROLE_CUSTOMER)) {
            $customerProperties = CustomerProperty::where(CustomerProperty::CUSTOMER_ID, $authUser->customer_id)->get();
            $model->whereIn(UDoseSite::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('id')->toArray());
        }

        return $model;
    }

    public function suppUsageForecast($id): array
    {
        $dailyRecords = DB::table('udose_record_twenty_four_hours')->select(['nutrient_flow', 'message_date'])
            ->where(
                'message_date',
                '>',
                Carbon::now()->subMonths(2)->startOfMonth()
            )->where('udose_record_twenty_four_hours.site_id', $id)->get();

        $avgDailyNutrientFlow = $dailyRecords->where(
            'message_date',
            '<=',
            Carbon::now()->subMonth()->endOfMonth()
        )->sum('nutrient_flow');
        $avgDailyNutrientFlow = roundTwo($avgDailyNutrientFlow / 1000);
        $avgDailyNutrientFlow = roundTwo($avgDailyNutrientFlow / 60);

        $lastMonthTotalSupp = $dailyRecords->where(
            'message_date',
            '>=',
            Carbon::now()->subMonth()->startOfMonth()
        )->where('message_date', '<=', Carbon::now()->subMonth()->endOfMonth())->sum('nutrient_flow');

        $lastMonthTotalSupp = roundTwo($lastMonthTotalSupp / 1000);

        $currentMonthTotalSupp = $dailyRecords->where('message_date', '>=', Carbon::now()->startOfMonth())->sum(
            'nutrient_flow'
        );

        $currentMonthTotalSupp = roundTwo($currentMonthTotalSupp / 1000);

        $noOfdaysLeftInThisMonth = Carbon::now()->endOfMonth()->diffInDays(Carbon::now());

        $forecastedMonthEnd = roundTwo((($avgDailyNutrientFlow * $noOfdaysLeftInThisMonth) + $currentMonthTotalSupp));

        try {
            $percent = ($forecastedMonthEnd / $lastMonthTotalSupp) * 100;
            if ($percent > 100) {
                $percentText = sprintf('Up %s over last month', ceil($percent - 100).'%');
            } else {
                $percentText = sprintf('Down %s over last month', ceil(100 - $percent).'%');
            }
        } catch (DivisionByZeroError $e) {
            $percentText = '-';
        }

        return [
            'last_month_total' => $lastMonthTotalSupp,
            'current_month_total' => $currentMonthTotalSupp,
            'forecasted_month_end' => $forecastedMonthEnd,
            'percent_text' => $percentText,
        ];
    }

    public function updateWithOutFetching(array $data, Site $model)
    {
        $model->fill($data);
        $model->save();

        return $model;
    }

    public function getAllQueryByDates(string $asOfDateFrom, string $asOfDateTo): Builder
    {
        return $this->model()->newQuery()
            ->where('created_at', '>=', $asOfDateFrom)
            ->where('created_at', '<=', $asOfDateTo);
    }
}
