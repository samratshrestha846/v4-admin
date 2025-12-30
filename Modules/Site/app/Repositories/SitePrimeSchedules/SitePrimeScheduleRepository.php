<?php

namespace Modules\Site\Repositories\SitePrimeSchedules;

use App\Repositories\BaseDBRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleUpdateRequestDTO;
use Modules\Site\Models\Concerns\ColumnConstants\SitePrimeScheduleColumnConstants;
use Modules\Site\Models\SitePrimeSchedule;
use Override;

class SitePrimeScheduleRepository extends BaseDBRepository implements SitePrimeScheduleRepositoryInterface
{
    #[Override]
    protected function model(): SitePrimeSchedule
    {
        return new SitePrimeSchedule;
    }

    #[Override]
    public function syncSchedules(SitePrimeScheduleUpdateRequestDTO $scheduleTimes, int $siteId): Collection
    {
        $keptTimes = [];

        foreach ($scheduleTimes->getScheduleTimes() as $time) {
            if (! $time) {
                continue;
            }

            $formattedTime = Carbon::createFromFormat('H:i', trim($time))->format('H:i:s');
            $keptTimes[] = $formattedTime;
        }

        $this->model()
            ->newQuery()
            ->where(SitePrimeScheduleColumnConstants::SITE_ID, $siteId)
            ->whereNotIn(SitePrimeScheduleColumnConstants::SCHEDULE_TIME, $keptTimes)
            ->delete();

        foreach ($keptTimes as $time) {
            $this->model()
                ->newQuery()
                ->updateOrCreate(
                    [
                        SitePrimeScheduleColumnConstants::SITE_ID => $siteId,
                        SitePrimeScheduleColumnConstants::SCHEDULE_TIME => $time,
                    ],
                    [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
        }

        return $this->model()
            ->newQuery()
            ->where(SitePrimeScheduleColumnConstants::SITE_ID, $siteId)
            ->get();
    }

    #[Override]
    public function deleteBySiteId(int $siteId): void
    {
        $this->model()->newQuery()
            ->where(SitePrimeScheduleColumnConstants::SITE_ID, $siteId)
            ->delete();
    }
}
