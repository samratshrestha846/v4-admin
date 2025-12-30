<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

interface UDoseRecordSettingRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getLatestBySiteId(int $siteId, ?Closure $closure = null): Model|Builder|null;

    public function getLiveStockCount(?int $siteId = null, ?Closure $closure = null): int|float;
}
