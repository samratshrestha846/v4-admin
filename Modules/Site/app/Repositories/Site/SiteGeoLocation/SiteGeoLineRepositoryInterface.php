<?php

namespace Modules\Site\Repositories\Site\SiteGeoLocation;

use App\Repositories\BaseDBRepositoryInterface;

interface SiteGeoLineRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getGeolocationFormattedByCustomerPropertyId(int $customerPropertyId): mixed;
}
