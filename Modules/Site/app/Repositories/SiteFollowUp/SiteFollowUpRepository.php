<?php

namespace Modules\Site\Repositories\SiteFollowUp;

use App\Repositories\BaseDBRepository;
use Modules\Site\Models\SiteFollowUp;

class SiteFollowUpRepository extends BaseDBRepository implements SiteFollowUpRepositoryInterface
{
    protected function model(): SiteFollowUp
    {
        return new SiteFollowUp;
    }
}
