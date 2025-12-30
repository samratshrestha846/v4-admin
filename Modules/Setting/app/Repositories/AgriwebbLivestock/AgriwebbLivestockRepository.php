<?php

namespace Modules\Setting\Repositories\AgriwebbLivestock;

use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Modules\Setting\Models\AgriwebbLivestock;

class AgriwebbLivestockRepository extends BaseDBRepository implements AgriwebbLivestockRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder
    {
        $query = $this->model()->newQuery();

        if ($closure instanceof Closure) {
            $closure($query);
        }
        $this->applyCriterias($query, $criterias);

        return $query;
    }

    protected function model(): AgriwebbLivestock
    {
        return new AgriwebbLivestock;
    }
}
