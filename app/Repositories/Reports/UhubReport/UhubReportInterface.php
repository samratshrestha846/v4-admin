<?php

namespace App\Repositories\Reports\UhubReport;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

/**
 * @UhubReportInterface
 */
interface UhubReportInterface extends BaseDBRepositoryInterface
{
    public function getDataForReportQuery(array $filterable, array $requestColumns);

    public function exportReport(?Closure $closure = null, CriteriaInterface ...$criterias): Builder;
}
