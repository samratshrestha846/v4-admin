<?php

namespace Modules\Horticulture\Repositories\UDoseAgSiteActivity;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\UdoseAgSiteActivity;

class UDoseAgSiteActivityRepository extends BaseDBRepository implements UDoseAgSiteActivityRepositoryInterface
{
    protected function model(): UDoseAgSiteActivity
    {
        return new UDoseAgSiteActivity;
    }
}
