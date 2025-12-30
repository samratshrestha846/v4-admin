<?php

namespace App\Repositories\LabTestResult;

use App\Models\LabTestResult;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LabTestResultRepository extends BaseDBRepository implements LabTestResultInterface
{
    public function exportLabReport(?Closure $closure = null): Builder
    {
        $query = $this->model()->newQuery();

        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query;
    }

    protected function model(): Model
    {
        return new LabTestResult;
    }
}
