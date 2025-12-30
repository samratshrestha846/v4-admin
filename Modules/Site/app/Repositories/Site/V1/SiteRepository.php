<?php

namespace Modules\Site\Repositories\Site\V1;

use App\Constants\Constants;
use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Customer\Models\Customer;
use Modules\Site\Models\Site;

/**
 * @SiteRepository
 *
 * @property Site $model
 */
class SiteRepository extends BaseRepository implements SiteInterface
{
    public function __construct(Site $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Builder[]|Collection
     */
    public function getList(Request $request): Collection|array
    {
        $model = $this->model->with(['device', 'latestFourHour', 'latestSetting'])
            ->forRole(Auth::user())
            ->filter($request);

        return $model->orderByDesc('id')->get();
    }

    public function create(array $data): mixed
    {
        return null;
        // TODO: Implement create() method.
    }

    public function update(array $data, $id): mixed
    {
        return null;
        // TODO: Implement update() method.
    }

    public function getLastSiteNumber(): int
    {
        $site = $this->model->newQueryWithoutScopes()->select('site_number')->orderByDesc('id')->first();

        return $site?->site_number ?: 0;
    }

    public function getCountByDoserStatus(string $status, $siteIds): int
    {
        $model = $this->model->newQuery()->where('status', Status::ACTIVE)
            ->whereIn('id', $siteIds)->whereNotNull('device_id')
            ->where('installation_type', 'udose');

        $model = match ($status) {
            'alarmed' => $model->where('is_alarmed', Status::ACTIVE),
            'running' => $model->where('is_running', Status::ACTIVE),
            'stopped' => $model->where('is_running', Status::INACTIVE)->where('is_alarmed', Status::INACTIVE),
        };

        return $model->count();
    }

    public function getTotalActiveCount($siteIds): int
    {
        $model = $this->model->newQuery()->where('status', Status::ACTIVE)
            ->whereNotNull('device_id')->where('installation_type', 'udose');

        if (! empty($siteIds)) {
            $model = $model->whereIn('id', $siteIds);
        }

        return $model->count();
    }

    public function getSiteIds(?Customer $customer = null, $customer_property_id = null): array
    {
        $sites = Site::query()->where(SiteColumnConstant::STATUS, Status::ACTIVE)
            ->where(SiteColumnConstant::INSTALLATION_TYPE, Constants::CONFIGURATION_UDOSE)
            ->get();
        $siteIds = $sites->pluck('id')->toArray();
        if ($customer) {
            $siteIds = $sites->whereIn('customer_property_id',
                $customer->customerProperties()->pluck('id'))->pluck('id')->toArray();
        }

        if ($customer_property_id) {
            $siteIds = $sites->where('customer_property_id', $customer_property_id)->pluck('id')->toArray();
        }

        return $siteIds;
    }

    public function getSiteDetailBySiteIds(?array $siteIds = [], $fromDate = null, bool $isFilterWithSiteId = false): Collection|array
    {
        $siteQuery = Site::query()
            ->with(['location', 'latestFourHour'])
            ->with([
                'udoseRecordTwentyFourHours' => function ($query) use ($fromDate) {
                    $query->where('message_date', '>', $fromDate);
                },
            ]);
        if ($siteIds || $isFilterWithSiteId) {
            $siteQuery->whereIn('id', $siteIds);
        }

        return $siteQuery->get();
    }

    public function getDropdown(): Collection
    {
        return $this->model->with(['device'])->where('status', Status::ACTIVE)->get();
    }

    public function getUdoseRecordTwentyFourRecords(string $key = 'water_flow'): float
    {
        return (float) $this->model->newQuery()->join('udose_record_twenty_four_hours', 'udose_record_twenty_four_hours.site_id',
            '=', 'sites.id')
            ->where('message_date', '>', now()->subDays(14))
            ->where($key, '!=', 0)
            ->average($key);
    }
}
