<?php

namespace Modules\Site\Repositories\SitePrimeSchedules;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Support\Collection;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleUpdateRequestDTO;

interface SitePrimeScheduleRepositoryInterface extends BaseDBRepositoryInterface
{
    public function syncSchedules(SitePrimeScheduleUpdateRequestDTO $scheduleTimes, int $siteId): Collection;

    public function deleteBySiteId(int $siteId): void;
}
