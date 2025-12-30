<?php

namespace Modules\Site\Repositories\Udose\SiteHealth;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

interface SiteHealthRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getAllBySiteId(int $siteId, ?Closure $closure = null): Collection|array;
}
