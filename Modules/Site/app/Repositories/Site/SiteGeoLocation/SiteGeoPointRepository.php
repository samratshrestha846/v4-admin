<?php

namespace Modules\Site\Repositories\Site\SiteGeoLocation;

use App\Enums\DatabaseConnection;
use App\Repositories\BaseDBRepository;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\SiteGeoPoint;

class SiteGeoPointRepository extends BaseDBRepository implements SiteGeoPointRepositoryInterface
{
    public function getGeolocationFormattedByCustomerPropertyId(int $customerPropertyId): mixed
    {
        $data = DB::connection(DatabaseConnection::PGSQL->value)->select(
            "SELECT *  FROM 
                (SELECT 'FeatureCollection' As type, array_to_json(array_agg(f))
                As features FROM 
                (SELECT 
                'Feature' As type, 
                ST_AsGeoJSON(ST_Transform(lg.geom, 4326),15,0)::json As geometry
                FROM site_geo_locations As lg where customer_property_id = ?) As f ) As fc",
            [$customerPropertyId]
        );
        $data[0]->features = json_decode($data[0]?->features);

        return $data[0];
    }

    protected function model(): SiteGeoPoint
    {
        return new SiteGeoPoint;
    }
}
