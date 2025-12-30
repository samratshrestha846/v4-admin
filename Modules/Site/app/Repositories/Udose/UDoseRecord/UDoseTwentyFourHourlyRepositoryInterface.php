<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface UDoseTwentyFourHourlyRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getBySiteId(int $siteId, ?Closure $closure = null): Collection|array;

    public function getRainFallBySiteId(int $siteId, ?Closure $closure = null): array;

    public function getRainFallByCustomerId(int $customerPropertyId, ?Closure $closure = null): Collection|array;

    public function getAggregateOfWaterFlowAndNutrientFlowByDate($startDate, $endDate, $creditType = null): \Illuminate\Database\Eloquent\Model|Builder|null;
}
