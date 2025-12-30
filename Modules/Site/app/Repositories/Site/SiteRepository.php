<?php

namespace Modules\Site\Repositories\Site;

use App\Constants\RoleConstants;
use App\Constants\Status;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Site;
use App\Repositories\BaseRepository;

use function auth;

use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordSetting;

/**
 * @SiteRepository
 */
class SiteRepository extends BaseRepository
{
    public function __construct(Site $model)
    {
        parent::__construct($model);
    }

    public function getAll(Request $request): Paginator
    {
        $authUser = Auth::user();
        $model = $this->model->with([
            'device' => function ($query) {
                $query->select('id', 'device_configuration_id', 'serial_number')->with([
                    'deviceConfiguration' => function ($query) {
                        $query->select('id', 'type');
                    },
                ]);
            },
            'customerProperty.region',
            'customerProperty.customer',
        ])->orderByDesc('id');
        $model = $this->searchModel($request, $model);
        $model = $this->fetchSitesByRole($model, $authUser);

        if ($request->has('with_relation')) {
            $model->with($request->get('with_relation'));
        }

        return $model->paginate();
    }

    public function searchModel(Request $request, $model): mixed
    {
        if ($request->has('search')) {
            $search = $request->get('search');
            $model = $model->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%");
                $query->orWhere('site_number', 'like', "%$search%");
                $query->orWhereHas('device', function ($query) use ($search) {
                    $query->where('serial_number', 'like', "%$search%");
                });
                $query->orWhere('credit_type', 'like', "%$search%");
            });
        }

        return $model;
    }

    /**
     * @param  User  $authUser
     */
    protected function fetchSitesByRole(Builder $model, Authenticatable $authUser): Builder
    {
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
            $model->whereIn('customer_property_id', $customerProperties->pluck('id')->toArray());
        }

        return $model;
    }

    public function getById(int $id, array $selectFields = []): Model
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $model = $this->model;
        if (! empty($selectFields)) {
            $model = $model->newQuery()->select($selectFields);
        } else {
            $model = $model->with([
                'device.stockType',
                'customerProperty.managers' => function ($query) {
                    $query->orderBy('first_name');
                },
                'lastUdoseRecordHour',
                'lastUdoseRecordFourHour',
                'lastUdoseRecordAlarm',
                'setting',
                'log' => function ($query) {
                    $query->with('user')->orderByDesc('id')->take(3);
                },
                'udoseRecordTwentyFourHour' => function ($query) {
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
                'nutridose',
                'lastNutridose',
                'region',
                'customerProperty',
            ]);
        }
        $model = $this->fetchSitesByRole($model, $authUser);

        return $model->findOrFail($id);
    }

    public function getForDashboard(Request $request): LengthAwarePaginator
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $sites = $this->model->with([
            'device.stockType',
            'device.deviceConfiguration' => function ($query) {
                $query->select('id', 'type');
            },
            'siteSupplement.nutrients.supplement',
            'siteSupplement.supplement',
            'lastUdoseRecordHour',
            'lastUdoseRecordAlarm',
            'lastUdoseRecordFourHour',
            'setting',
            'udoseRecordTwentyFourHour' => function ($query) {
                $query->select(DB::raw('id, site_id, water_flow , CASE 
                                    WHEN guessed_nutrient_flow IS NOT null THEN guessed_nutrient_flow
                                ELSE nutrient_flow
                            END as nutrient_flow,
                            message_date')
                )->where(
                    'message_date',
                    '>',
                    Carbon::now()->subDays(14)
                )
                    ->orderBy('message_date', 'ASC');
            },
            'nutridoseWaterFlow',
            'lastNutridose',
            'region',
            'latestUdoseRecordAlarm.alarmType',
        ]);

        $sites = $this->fetchSitesByRole($sites, $authUser);

        $sites = $this->searchModel($request, $sites);

        $sites = $this->dashboardFilter($sites, $request);

        if ($request->filled('region')) {
            $sites = $sites->whereRelation('customerProperty', 'region_id', '=', $request->get('region'));
        }

        if ($request->filled('customer_property_id')) {
            $sites = $sites->where('customer_property_id', $request->get('customer_property_id'));
        }

        /** sort site by name and site number. Default sort id desc */
        if (! empty($request->get('sort'))) {
            [$col, $sortOrder] = explode('-', $request->get('sort'));
            $sites = $sites->orderBy($col, $sortOrder);
        } else {
            $sites = $sites->orderByDesc('id');
        }

        if ($request->filled('assigned_to_me')) {
            $customerPropertiesIds = DB::connection(DatabaseConnection::AUTH_DB->value)->table('customer_property_users')
                ->where('user_id', auth()->id())
                ->pluck('customer_property_id')->toArray();
            $sites = $sites->whereIn('customer_property_id', $customerPropertiesIds);
        }

        return $sites->where('status', Status::ACTIVE)->paginate();
    }

    public function dashboardFilter($sites, Request $request): mixed
    {
        if (is_null($request->get('filter'))) {
            return $sites;
        }

        $filters = explode(',', $request->get('filter'));
        if (! $filters) {
            return $sites;
        }

        return $sites->where(function ($query) use ($filters) {
            foreach ($filters as $filter) {
                if ($filter === 'credit_expired') {
                    $query->orWhere('credit_until', '<', Carbon::now()->format('Y-m-d'));
                } else {
                    $query->orWhereHas('lastUdoseRecordHour', function ($query) use ($filter) {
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

    /**
     * @return mixed
     */
    public function getSiteListForDropdown(Request $request)
    {
        return $this->model->select(['id', 'name'])->orderBy('name', 'ASC')->get();
    }

    public function getDataForUdoseSummary(Request $request, $id, $dateFrom, $dateTo): mixed
    {
        return $this->model->select(['id', 'name', 'site_number'])
            ->with([
                'udoseRecordHour' => function ($query) use ($dateFrom, $dateTo) {
                    $query->select('id', 'site_id', 'water_flow', 'nutrient_flow', 'message_date', 'status_code')
                        ->whereBetween('message_date', [$dateFrom, $dateTo])
                        ->orderBy('message_date', 'ASC');
                },
                'udoseRecordFourHour' => function ($query) use ($dateFrom, $dateTo) {
                    $query->select(
                        'id',
                        'site_id',
                        'message_date',
                        'highest_conductivity',
                        'lowest_conductivity',
                        'nutrient_tank_level',
                        'tank_level_percent'
                    )
                        ->whereBetween('message_date', [$dateFrom, $dateTo])
                        ->orderBy('message_date', 'ASC');
                },
                'health' => function ($query) use ($dateFrom, $dateTo) {
                    $query->select('id', 'site_id', 'battery_voltage', 'solar_voltage', 'message_date')
                        ->whereBetween('message_date', [$dateFrom, $dateTo])
                        ->orderBy('message_date', 'ASC');
                },
            ])
            ->find($id);
    }

    public function getAlarmHistory(Request $request, $id): mixed
    {
        /** @var User $user */
        $user = auth()->user();
        $dateFrom = $request->get('date_from');
        if (! $dateFrom) {
            $dateFrom = Carbon::now()->subDays(60)->toDateString();
        }
        $dateTo = $request->get('date_to');
        if (! $dateTo) {
            $dateTo = Carbon::now()->toDateString();
        }

        /** @var Site $site */
        $site = $this->model->newQuery()->findOrFail($id);
        $alarmRecordQuery = UdoseRecordAlarm::query()->where('site_id', $site->id)
            ->whereDate('message_date', '>=', $dateFrom)
            ->whereDate('message_date', '<=', $dateTo)
            ->orderByDesc('id')
            ->with('alarmType');

        if ($user->isCustomer()) {
            $alarmRecordQuery->whereHas('alarmType', function ($query) {
                $query->where('visible_to_customers', true);
            });
        }

        $alarmRecords = $alarmRecordQuery->get();

        $alarmRecords->each(function ($alarmRecord) use ($site) {
            $setting = UdoseRecordSetting::query()->where('site_id', $site->id)
                ->whereRaw('message_date <= ?', $alarmRecord->message_date)
                ->orderBy('message_date', 'desc')
                ->select([
                    'conductivity_alarm_level',
                    'conductivity_skip_limit',
                    'conductivity_skip_level',
                    'water_flow_limit_per_hr',
                ])
                ->limit(1)
                ->first();
            $alarmRecord->setAttribute('setting', $setting);
        });

        return $alarmRecords;
    }

    public function getSiteListForMap(Request $request): mixed
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $model = $this->model->newQuery()->whereNotNull(SiteColumnConstant::DEVICE_ID)->select([
            'id', 'name', 'site_number', 'status',
        ])
            ->whereNotIn('status', [Status::INACTIVE, Status::TEST_SITE])
            ->with('location');

        $model = $this->fetchSitesByRole($model, $authUser);
        $model = $this->searchModel($request, $model);

        return $model->get();
    }
}
