<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface UDoseRecordHourRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getAllBySiteId(int $siteId, ?Closure $closure = null): Collection|array;

    public function getHourlyMessageWithSiteQuery(?Closure $closure = null): Builder;
}
