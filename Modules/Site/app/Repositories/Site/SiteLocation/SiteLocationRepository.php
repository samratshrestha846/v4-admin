<?php

namespace Modules\Site\Repositories\Site\SiteLocation;

use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Models\SiteLocation;

class SiteLocationRepository extends BaseDBRepository implements SiteLocationRepositoryInterface
{
    public function getSiteLocationByActionQuery(string $action, ?Closure $closure = null): Builder
    {
        $query = $this->model()->newQuery()->where(
            SiteLocationColumnConstant::ACTION,
            $action
        );
        if ($closure) {
            $closure($query);
        }

        return $query;
    }

    protected function model(): SiteLocation
    {
        return new SiteLocation;
    }

    public function getSiteLocationsByIds(array $ids, ?Closure $closure = null): Builder
    {
        $query = $this->model()
            ->newQuery()
            ->whereIn('id', $ids);
        if ($closure) {
            $closure($query);
        }

        return $query;
    }
}
