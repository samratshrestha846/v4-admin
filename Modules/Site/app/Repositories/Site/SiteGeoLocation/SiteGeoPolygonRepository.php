<?php

namespace Modules\Site\Repositories\Site\SiteGeoLocation;

use App\Models\Concerns\ColumnConstants\V1\SiteGeoLocationColumnConstant;
use App\Repositories\BaseDBRepository;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\SiteGeoLine;

class SiteGeoPolygonRepository extends BaseDBRepository implements SiteGeoLineRepositoryInterface
{
    public function getGeolocationFormattedByCustomerPropertyId(int $customerPropertyId): mixed
    {
        $data = $this->model()
            ->newQuery()
            ->addSelect(DB::raw('ST_AsGeoJSON(ST_Transform(geom, 4326),15,0)::json As geometry'))
            ->where(SiteGeoLocationColumnConstant::CUSTOMER_PROPERTY_ID, $customerPropertyId);

        //        $data = DB::connection('pgsql')->select(
        //            "SELECT *  FROM
        //                (SELECT 'FeatureCollection' As type, array_to_json(array_agg(f))
        //                As features FROM
        //                (SELECT
        //                'Feature' As type,
        //                ST_AsGeoJSON(ST_Transform(lg.geom, 4326),15,0)::json As geometry
        //                FROM site_geo_locations As lg where customer_property_id = ?) As f ) As fc",
        //            [$customerPropertyId]
        //        );
        //        $data[0]->features = json_decode($data[0]?->features);
        return $data[0];
    }

    protected function model(): SiteGeoLine
    {
        return new SiteGeoLine;
    }
}
