<?php

namespace App\Repositories\Supplement;

use App\Models\Supplement;
use App\Repositories\BaseDBRepositoryInterface;

interface SupplementRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getLatestByExternalDeviceId(int $externalId): Supplement;
}
