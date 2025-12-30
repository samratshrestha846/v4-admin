<?php

namespace Modules\Site\Repositories\Site\SiteGeoLocation;

use App\Repositories\BaseDBRepositoryInterface;

interface SiteGeoPolygonRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getGeolocationFormattedByCustomerPropertyId(int $customerPropertyId): mixed;
}
