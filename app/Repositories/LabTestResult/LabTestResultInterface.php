<?php

namespace App\Repositories\LabTestResult;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

interface LabTestResultInterface extends BaseDBRepositoryInterface
{
    public function exportLabReport(?Closure $closure = null): Builder;
}
