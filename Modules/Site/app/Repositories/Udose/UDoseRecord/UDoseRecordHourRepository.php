<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Constants\DBTables;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Modules\Site\Models\UdoseRecordHour;

class UDoseRecordHourRepository extends BaseDBRepository implements UDoseRecordHourRepositoryInterface
{
    protected function model(): UdoseRecordHour
    {
        return new UdoseRecordHour;
    }

    protected function getBySiteIdQuery(int $siteId): Builder
    {
        return $this->model()->newQuery()
            ->where('site_id', $siteId);
    }

    public function getAllBySiteId(int $siteId, ?Closure $closure = null): Collection|array
    {
        $query = $this->getBySiteIdQuery($siteId);
        if ((bool) $closure) {
            $closure($query);
        }

        return $query->get();
    }

    public function getHourlyMessageWithSiteQuery(?Closure $closure = null): Builder
    {
        $query = $this->model()->newQuery()->join(
            DBTables::SITES,
            sprintf('%s.id', DBTables::SITES),
            '=',
            sprintf('%s.site_id', DBTables::UDOSE_RECORD_HOURS)
        );
        if ((bool) $closure) {
            $closure($query);
        }

        return $query;
    }
}
