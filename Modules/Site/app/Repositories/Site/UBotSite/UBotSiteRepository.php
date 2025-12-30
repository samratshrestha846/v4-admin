<?php

namespace Modules\Site\Repositories\Site\UBotSite;

use App\Repositories\BaseDBRepository;
use Modules\Site\Models\UBotSite;

class UBotSiteRepository extends BaseDBRepository implements UBotSiteRepositoryInterface
{
    protected function model(): UBotSite
    {
        return new UBotSite;
    }
}
