<?php

namespace App\Repositories\LabSampleType;

use App\Models\LabSampleType;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

/**
 * @LabSampleTypeRepository
 */
class LabSampleTypeRepository extends BaseDBRepository implements LabSampleTypeInterface
{
    protected function model(): Model
    {
        return new LabSampleType;
    }
}
