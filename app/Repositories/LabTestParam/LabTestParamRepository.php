<?php

namespace App\Repositories\LabTestParam;

use App\Models\LabTestParam;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

/**
 * @LabTestParamRepository
 */
class LabTestParamRepository extends BaseDBRepository implements LabTestParamInterface
{
    protected function model(): Model
    {
        return new LabTestParam;
    }
}
