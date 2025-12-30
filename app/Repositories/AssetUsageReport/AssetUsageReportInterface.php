<?php

namespace App\Repositories\AssetUsageReport;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

interface AssetUsageReportInterface extends BaseDBRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder;
}
