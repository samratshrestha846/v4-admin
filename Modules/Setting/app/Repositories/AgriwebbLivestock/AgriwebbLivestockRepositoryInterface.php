<?php

namespace Modules\Setting\Repositories\AgriwebbLivestock;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

interface AgriwebbLivestockRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder;
}
