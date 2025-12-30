<?php

namespace Modules\Site\Repositories\Udose\V2;

use App\Repositories\BaseRepositoryInterface;

interface UdoseInterface extends BaseRepositoryInterface
{
    public function getList($request);
}
