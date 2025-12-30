<?php

namespace App\Criterias;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Constants\RoleConstants;
use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\CriteriaInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Models\User;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteDashboardListRequestDTO;
use Modules\Site\Models\Site;

class UDoseSiteDashboardListCriteria implements CriteriaInterface
{
    public function __construct(private UDoseSiteDashboardListRequestDTO $uDoseSiteListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        $builder = $this->relationToBeLoadedInDashboard($builder)
            ->accessRole()
            ->where('status', Status::ACTIVE)
            ->where(SiteColumnConstant::INSTALLATION_TYPE, Constants::CONFIGURATION_UDOSE);

        $this->dashboardFilter($builder);

        if ($this->uDoseSiteListRequestDTO->search) {
            $builder->where('name', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%')
                ->orWhere('site_number', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%')
                ->orWhereHas('device', function ($query) {
                    $query->where('serial_number', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%');
                })
                ->where('credit_type', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%');
        }

        if ((bool) $this->uDoseSiteListRequestDTO->assignedToMe) {
            $builder->whereRaw(sprintf('%s.customer_property_id IN (SELECT customer_property_id FROM customer_property_users WHERE user_id = ?)',
                DBTables::SITES), [auth()->id()]);
        }

        if ($this->uDoseSiteListRequestDTO->regionId) {
            $builder->whereRelation('customerProperty', 'region_id', '=', $this->uDoseSiteListRequestDTO->regionId);
        }

        if ($this->uDoseSiteListRequestDTO->customerPropertyId) {
            $builder->where('customer_property_id', $this->uDoseSiteListRequestDTO->customerPropertyId);
        }

        $sort = $this->resolveSortParameter($this->uDoseSiteListRequestDTO->sortBy ?: 'id');
        $builder->orderBy($sort, $this->uDoseSiteListRequestDTO->sortDirection ?: 'DESC');

        return $builder;
    }

    private function relationToBeLoadedInDashboard(Builder $builder): Builder
    {
        return $builder->with([
            'device.stockType',
            'device.deviceConfiguration' => function ($query) {
                $query->select('id', 'type');
            },
            'latestTwentyFourHour',
            'latestUdoseRecordAlarm',
            'latestUdoseRecordFourHour',
            'udoseRecordSetting',
            'udoseRecordTwentyFourHours' => function ($query) {
                $query->select(
                    'id',
                    'site_id',
                    'water_flow',
                    'nutrient_flow',
                    'message_date'
                )->where(
                    'message_date',
                    '>',
                    Carbon::now()->subDays(14)
                )
                    ->orderBy('message_date', 'ASC');
            },
            'region',
        ]);
    }

    private function dashboardFilter(Builder $sites)
    {
        return $sites->where(function ($query) {
            foreach ($this->uDoseSiteListRequestDTO->filters as $filter) {
                if ($filter === 'credit_expired') {
                    $query->orWhere('credit_until', '<', Carbon::now()->format('Y-m-d'));
                } else {
                    $query->orWhereHas('latestUdoseRecordHour', function ($query) use ($filter) {
                        $query->where('status_code', $filter);
                        /** @var User $authUser */
                        $authUser = Auth::user();
                        ($authUser->hasRole([
                            RoleConstants::ROLE_SUPER_ADMIN,
                            RoleConstants::ROLE_ADMIN,
                        ])) || $query->where(
                            'credit_until',
                            '>=',
                            Carbon::now()->format('Y-m-d')
                        );
                    });
                }
            }
        });
    }

    private function resolveSortParameter(string $data): string
    {
        $relationMapping = (new Site)->relationMapping;
        if (str_contains($data, '.')) {
            $explode = explode('.', $data);
            $explode[0] = $relationMapping[$explode[0]] ?? $explode[0];
            $explode[1] = $relationMapping[$explode[1]] ?? $explode[1];

            return $explode[0].'.'.$explode[1];
        } else {
            return $this->site->relationMapping[$data] ?? $data;
        }
    }
}
