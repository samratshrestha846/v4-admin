<?php

namespace App\Repositories\CeresTag;

use App\Models\CeresTag\CeresTagPFIDailySummary;
use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Support\Facades\DB;

/**
 * @CeresTagRepository
 */
class CeresTagPFIDailySummaryRepository extends BaseDBRepository implements CeresTagPFIDailySummaryRepositoryInterface
{
    public function getSummaryGroupByDate(?Closure $closure = null, CriteriaInterface ...$criteria): \Illuminate\Database\Eloquent\Collection|array
    {
        $query = $this->model()
            ->newQuery()
            ->select(
                DB::raw('DATE_FORMAT(observation_date,"%Y-%m-%d") as observation_date,
                        sum(JSON_EXTRACT(data,"$[0]")) index_0,
                        sum(JSON_EXTRACT(data,"$[1]")) index_1,
                        sum(JSON_EXTRACT(data,"$[2]")) index_2,
                        sum(JSON_EXTRACT(data,"$[3]")) index_3,
                        sum(JSON_EXTRACT(data,"$[4]")) index_4,
                        sum(JSON_EXTRACT(data,"$[5]")) index_5,
                        sum(JSON_EXTRACT(data,"$[6]")) index_6,
                        sum(JSON_EXTRACT(data,"$[7]")) index_7,
                        sum(JSON_EXTRACT(data,"$[8]")) index_8'
                )
            )
            ->groupBy(DB::raw("DATE_FORMAT(observation_date, '%Y-%m-%d')"));

        $this->applyCriterias($query, $criteria);
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->get();
    }

    protected function model(): CeresTagPFIDailySummary
    {
        return new CeresTagPFIDailySummary;
    }
}
