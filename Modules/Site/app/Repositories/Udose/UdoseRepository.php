<?php

namespace Modules\Site\Repositories\Udose;

use App\AppConstants;
use App\AwsWrapper;
use App\Constants\Constants;
use App\Constants\ErrorCode;
use App\Constants\SiteActivityConstant;
use App\Constants\Status;
use App\Enums\SettingKey;
use App\Events\SiteCreated;
use App\Events\SiteUpdated;
use App\Exceptions\BaseException;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DivisionByZeroError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteActivity;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;
use Modules\Site\Services\LogSiteActivityService;
use Override;

/**
 * @UdoseRepository
 */
class UdoseRepository extends BaseRepository implements UdoseInterface
{
    public function __construct(
        protected Site $site,
        protected AwsWrapper $aws,
        protected UdoseRecordTwentyFourHour $twentyFourHour,
    ) {
        parent::__construct($site);
    }

    /**
     * @return mixed
     */
    public function getList(Request $request)
    {
        $model = $this->site
            ->where('installation_type', Constants::CONFIGURATION_UDOSE)
            ->with([
                'device',
                'latestSetting' => function ($query) {
                    $query->select([
                        'id',
                        'supplement_id',
                        'message_date',
                        'target_dose',
                        'trigger_point',
                        'udose_record_settings.site_id',
                    ]);
                },
                'latestFourHour' => function ($query) {
                    $query->select([
                        'id',
                        'tank_level_percent',
                        'nutrient_tank_level',
                        'udose_record_four_hours.site_id',
                    ]);
                },
            ])
            ->withAvg('udoseRecordTwentyFourHoursAverage', 'nutrient_flow')
            ->filter($request);

        return $model->orderByDesc('id')->get();
    }

    /**
     * @return mixed
     */
    public function getDetail(Request $request, $id)
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);

        return $this->site
            ->where('installation_type', Constants::CONFIGURATION_UDOSE)
            ->with([
                'device',
                'latestFourHour',
                'latestSetting',
                'udoseRecordTwentyFourHours' => function ($query) use ($dateTo, $dateFrom) {
                    $query->where('message_date', '>=', $dateFrom)
                        ->where('message_date', '<=', $dateTo);
                },
                'customerProperty.managers.roles',
                'siteNotes' => function ($query) {
                    $query->limit(5)->orderByDesc('id');
                },
                'latestAlarm',
                'location',
                'customerProperty.customer',
                'customerProperty.region',
                'siteSettings',
            ])
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        $udoseSite = $this->site->create($data);

        event(new SiteCreated($udoseSite, Auth::user()));

        return $udoseSite;
    }

    public function getUdoseRecordByType($model, $siteId, $dateFrom, $dateTo)
    {
        return $model
            ->where('site_id', $siteId)
            ->where('message_date', '>=', $dateFrom)
            ->where('message_date', '<=', $dateTo)
            ->orderBy('id', 'ASC')->get();
    }

    /**
     * @return mixed|void|null
     */
    #[Override]
    public function updateSetting(Request $request, int $siteId)
    {
        $key = $request->get('key');
        $newValue = $request->get('value');

        if ($request->has('is_custom')) {
            $this->customRegisterAddress($key, $newValue, $siteId);

            return;
        }

        if ($key === SettingKey::PRIME_DOSER->value) {
            $this->checkIfAlreadyPrimed($siteId);
            $newValue = 1;
        }

        if ($key === SettingKey::CLEAR_ALARM->value) {
            $this->checkAlarmType($siteId);
            $newValue = 0;
        }

        $avoidKeys = array_map(fn ($case) => $case->value, SettingKey::avoidableKeys());

        /** @var User $user */
        $user = Auth::user();
        $oldValue = null;

        if (! in_array($key, $avoidKeys, true) && ! is_numeric($key)) {
            $udoseSetting = UdoseRecordSetting::query()->where('site_id',
                $siteId)->orderByDesc('id')->latest()->first();

            if (! $udoseSetting) {
                throw new BaseException('Setting not found');
            }
            if ($udoseSetting->telemetry_major_version >= 7) {
                if ($key === SettingKey::NEW_NUTRIENT_SELECTION->value) {
                    /**
                     * set 86 (combined nutrient setting) to new value: 999991320 >>>  99, 999, 1320 - only density matters (for pressure level sensor)
                     * $supplementId(99).$concentration(999).$density
                     */
                    $density = $newValue;
                    $newValue = "99999$density";
                }
            } else {
                /**
                 * This is for firmware version less than 7, where only 4 nutrients are set
                 */
                if ($key === SettingKey::NUTRIENT_SELECTION->value) {
                    $this->handleNewSupplementsUpdate($siteId, $newValue);
                    if ($newValue > 4) {
                        return;
                    }
                }
            }

            if ($key !== SettingKey::NEW_NUTRIENT_SELECTION->value) {
                if ($newValue === $udoseSetting?->$key) {
                    throw new BaseException('Setting is already set, Please update the settings');
                }
                $oldValue = $udoseSetting?->$key;
            }
        }

        $activityId = LogSiteActivityService::factory($siteId, $user->id, $key, $newValue, $oldValue)->logActivity();

        $data = [
            'site_id' => $siteId,
            'action' => $key,
            'value' => $newValue,
            'activity_id' => $activityId,
        ];

        $queueId = $this->aws->push(AppConstants::UDOSE_CHANGE_SETTING_KEY, $data);
        if ($queueId) {
            SiteActivity::query()->where('id', $activityId)->update(['status' => 1, 'forward_status' => 'Queued']);

            return $queueId;
        } else {
            throw new BaseException('Update command sending failed.');
        }
    }

    public function customRegisterAddress($key, $value, $siteId): void
    {
        $data = [
            'site_id' => $siteId,
            'action' => $key,
            'value' => $value,
        ];

        $queueId = $this->aws->push(AppConstants::UDOSE_CUSTOM_ADDRESS_REGISTER, $data);
    }

    public function checkIfAlreadyPrimed(int $siteId): void
    {
        $siteActivity = SiteActivity::query()
            ->select(['id', 'created_at'])
            ->where('type', SiteActivityConstant::PRIME_DOSER)
            ->where('site_id', $siteId)
            ->latest()
            ->first();

        if ($siteActivity && $siteActivity->created_at->isToday()) {
            $diffInMinutes = $siteActivity->created_at->diffInMinutes();

            if ($diffInMinutes < 10) {
                throw new BaseException('Doser has been primed already. Please wait for 10 minutes to prime again.');
            }
        }
    }

    public function checkAlarmType(int $siteId): bool
    {
        $site = $this->site->find($siteId);

        if (! $site) {
            throw new BaseException('Site not found.');
        }

        if (! $site->is_alarmed) {
            throw new BaseException('There is no alarm recorded for this site.');
        }

        $udoseSetting = UdoseRecordAlarm::query()->where('site_id', $siteId)->latest()->first();

        if (
            $udoseSetting->error_code === ErrorCode::DOSER_BATTERY_LOW ||
            $udoseSetting->error_code === ErrorCode::DOSER_CONDUCTIVITY_ABOVE_ALARM_LEVEL ||
            $udoseSetting->error_code === ErrorCode::CONDUCTIVITY_SPIKE_NOT_DETECTED
        ) {
            throw new BaseException('Battery and Conductivity Alarm cannot be cleared.');
        }

        return true;
    }

    /**
     * Until new supplements are supported in firmware, update only in database from here.
     */
    protected function handleNewSupplementsUpdate($siteId, $newValue): void
    {
        /** @var UdoseRecordSetting $setting */
        $setting = UdoseRecordSetting::query()->where('site_id', $siteId)->latest()->first();
        $setting->external_device_id = $newValue;
        $setting->supplement_id = $this->getSupplementIdFromExternalDeviceId($newValue);
        $setting->save();
    }

    private function getSupplementIdFromExternalDeviceId(int $externalDeviceId): int
    {
        $supplement = Supplement::query()->where(SupplementColumnConstant::IS_ACTIVE, Status::ACTIVE)
            ->where(SupplementColumnConstant::EXTERNAL_DEVICE_ID, $externalDeviceId)->first();

        if ($supplement) {
            return $supplement->id;
        }

        return 0;
    }

    /**
     * @return mixed
     */
    public function update(array $data, $id)
    {
        $site = $this->site->newQueryWithoutScopes()->findOrFail($id);
        $oldSite = clone $site;
        $site->fill($data);
        $site->save();

        event(new SiteUpdated($site, $oldSite, Auth::user()));

        return $site;
    }

    /**
     * @return mixed
     */
    public function getUdoseSetting(Request $request, int $id)
    {
        return UdoseRecordSetting::query()->where('site_id', $id)->latest()->first();
    }

    public function suppUsageForecast(Request $request, int $id): array
    {
        $dailyRecords = DB::table('udose_record_twenty_four_hours')
            ->select(['nutrient_flow', 'message_date'])
            ->where('message_date', '>', Carbon::now()->subMonths(2)->startOfMonth())
            ->where('udose_record_twenty_four_hours.site_id', $id)
            ->get();

        $avgDailyNutrientFlow = $dailyRecords
            ->where('message_date', '<=', Carbon::now()->subMonth()->endOfMonth())->sum('nutrient_flow');
        $avgDailyNutrientFlow = roundTwo($avgDailyNutrientFlow / 1000);
        $avgDailyNutrientFlow = roundTwo($avgDailyNutrientFlow / 60);

        $lastMonthTotalSupp = $dailyRecords->where('message_date', '>=', Carbon::now()->subMonth()->startOfMonth())
            ->where('message_date', '<=', Carbon::now()->subMonth()->endOfMonth())
            ->sum('nutrient_flow');

        $lastMonthTotalSupp = roundTwo($lastMonthTotalSupp / 1000);

        $currentMonthTotalSupp = $dailyRecords->where('message_date', '>=', Carbon::now()->startOfMonth())
            ->sum('nutrient_flow');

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

    protected function getDensity(int $suppId, int $conc): int
    {
        /** @var Supplement $supp */
        $supp = Supplement::query()->find($suppId);

        // $density = (pureSuppDensity * (conc / 100)) + (waterDensity * (1 - (conc / 100)))
        return (int) round(($supp->density * $conc / 100) + (1000 * (1 - $conc / 100)));
    }
}
