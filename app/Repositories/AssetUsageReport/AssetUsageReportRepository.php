<?php

namespace App\Repositories\AssetUsageReport;

use App\Models\AssetUsageReport;
use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

class AssetUsageReportRepository extends BaseDBRepository implements AssetUsageReportInterface
{
    protected function model(): AssetUsageReport
    {
        return new AssetUsageReport;
    }

    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        foreach ($criterias as $criteria) {
            $criteria->apply($query);
        }

        return $query;
    }
}
