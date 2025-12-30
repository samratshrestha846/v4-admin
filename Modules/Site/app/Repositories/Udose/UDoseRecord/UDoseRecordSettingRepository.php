<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Constants\DBTables;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\Site;
use Modules\Site\Models\UdoseRecordSetting;

class UDoseRecordSettingRepository extends BaseDBRepository implements UDoseRecordSettingRepositoryInterface
{
    public function getLatestBySiteId(int $siteId, ?Closure $closure = null): Model|Builder|null
    {
        $query = $this->getBySiteIdQuery($siteId);
        if ((bool) $closure) {
            $closure($query);
        }

        return $query
            ->latest()
            ->with('siteSupplement.supplement', 'siteSupplement.nutrients.supplement')
            ->first();
    }

    protected function getBySiteIdQuery(int $siteId): Builder
    {
        return $this->model()->where('site_id', $siteId);
    }

    protected function model(): UdoseRecordSetting
    {
        return new UdoseRecordSetting;
    }

    public function getLiveStockCount(?int $siteId = null, ?Closure $closure = null): int|float
    {
        return $this->model()
            ->join(DBTables::SITES, DBTables::SITES.'.id', UdoseRecordSetting::SITE_ID)
            ->where(Site::STATUS, 1)
            ->whereRaw(DB::raw(sprintf('%s.id IN (select max(id) FROM %s GROUP BY site_id )', DBTables::UDOSE_RECORD_SETTINGS, DBTables::UDOSE_RECORD_SETTINGS)))
            ->sum('livestock_count');
    }
}
