<?php

namespace Modules\Site\Repositories\Site\SiteLocation;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

interface SiteLocationRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getSiteLocationByActionQuery(string $action, ?Closure $closure = null): Builder;

    public function getSiteLocationsByIds(array $ids, ?Closure $closure = null): Builder;
}
