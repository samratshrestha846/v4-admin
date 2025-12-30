<?php

namespace App\Repositories\CeresTag;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

/**
 * @CeresTagPFIDailySummaryRepositoryInterface
 */
interface CeresTagPFIDailySummaryRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getSummaryGroupByDate(?Closure $closure = null, CriteriaInterface ...$criteria): Collection|array;
}
