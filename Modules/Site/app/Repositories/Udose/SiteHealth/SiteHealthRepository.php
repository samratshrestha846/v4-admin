<?php

namespace Modules\Site\Repositories\Udose\SiteHealth;

use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Modules\Site\Models\SiteHealth;

class SiteHealthRepository extends BaseDBRepository implements SiteHealthRepositoryInterface
{
    protected function model(): SiteHealth
    {
        return new SiteHealth;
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
}
