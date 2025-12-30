<?php

namespace App\Repositories\LabReport;

use App\Models\LabReport;
use App\Repositories\BaseDBRepository;

class LabReportRepository extends BaseDBRepository implements LabReportInterface
{
    protected function model(): LabReport
    {
        return new LabReport;
    }
}
