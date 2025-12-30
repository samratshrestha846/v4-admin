<?php

namespace Modules\Site\Repositories\Site\SiteGeoLocation;

use App\Repositories\BaseDBRepositoryInterface;

interface SiteGeoPointRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getGeolocationFormattedByCustomerPropertyId(int $customerPropertyId): mixed;
}
