<?php

namespace Modules\Site\Repositories\Site;

use App\Repositories\BaseDBRepository;
use Modules\Site\Models\SiteSupplement;

class SiteSupplementRepository extends BaseDBRepository implements SiteSupplementRepositoryInterface
{
    protected function model(): SiteSupplement
    {
        return new SiteSupplement;
    }
}
