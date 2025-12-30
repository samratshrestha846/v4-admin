<?php

namespace App\Repositories\MapLayer;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Map\MapLayer;
use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MapLayerRepository extends BaseDBRepository implements MapLayerRepositoryInterface
{
    protected function model(): MapLayer
    {
        return new MapLayer;
    }

    public function getAllByCustomerId(
        int $customerId,
        ?Closure $closure = null,
        CriteriaInterface ...$criterias
    ): Collection {
        $mapLayerIds = $this->getAllMapLayersByCustomerIds($customerId);

        return $this->model()->newQuery()->whereIn('id', $mapLayerIds)->get();
    }

    private function getAllMapLayersByCustomerIds(int $customerId): array
    {
        $resultSet = DB::connection(DatabaseConnection::PGSQL->value)
            ->select(
                sprintf(
                    '
                        (SELECT distinct map_layer_id FROM %s WHERE customer_property_id = ?) UNION
                        (SELECT distinct map_layer_id FROM %s WHERE customer_property_id = ?) UNION
                        (SELECT distinct map_layer_id FROM %s WHERE customer_property_id = ?) UNION
                        (SELECT distinct map_layer_id FROM %s WHERE customer_property_id = ?) UNION
                        (SELECT distinct map_layer_id FROM %s WHERE customer_property_id = ?)
                        
                    ',
                    DBTables::SITE_GEO_MULTI_POLYGONS,
                    DBTables::SITE_GEO_MULTI_LINES,
                    DBTables::SITE_GEO_LINES,
                    DBTables::SITE_GEO_POINTS,
                    DBTables::SITE_GEO_POLYGONS,

                ),
                [$customerId, $customerId, $customerId, $customerId, $customerId]
            );

        return array_column($resultSet, 'map_layer_id');
    }

    public function getCoordinateByCustomerIdAndMapLayerId(int $customerId, int $mapLayerId): array|Collection
    {
        $coordinates = [
            'type' => 'FeatureCollection',
            'features' => [],
        ];

        $coordinates['features'] = array_merge(
            $coordinates['features'],
            $this->getCoordinateByCustomerIdAndTable($customerId, $mapLayerId, DBTables::SITE_GEO_MULTI_POLYGONS) ?: []
        );
        $coordinates['features'] = array_merge(
            $coordinates['features'],
            $this->getCoordinateByCustomerIdAndTable($customerId, $mapLayerId, DBTables::SITE_GEO_POINTS) ?: []
        );

        $coordinates['features'] = array_merge(
            $coordinates['features'],
            $this->getCoordinateByCustomerIdAndTable($customerId, $mapLayerId, DBTables::SITE_GEO_MULTI_LINES) ?: []
        );

        $coordinates['features'] = array_merge(
            $coordinates['features'],
            $this->getCoordinateByCustomerIdAndTable($customerId, $mapLayerId, DBTables::SITE_GEO_POLYGONS) ?: []
        );

        $coordinates['features'] = array_merge(
            $coordinates['features'],
            $this->getCoordinateByCustomerIdAndTable($customerId, $mapLayerId, DBTables::SITE_GEO_MULTI_POLYGONS) ?: []
        );

        return $coordinates;
    }

    protected function getCoordinateByCustomerIdAndTable(int $customerId, int $mapLayerId, string $tableName): mixed
    {
        $resultSet = DB::connection(DatabaseConnection::PGSQL->value)
            ->select(
                sprintf(
                    " 
                    (SELECT json_agg(
                            json_build_object(
                                'type',       'Feature',
                                'geometry',   ST_AsGeoJSON(geom)::json,
                                'properties', json_build_object(
                                                 'name', name
                                               )
                            )
                        )
                    FROM %s WHERE customer_property_id = ? 
                    AND map_layer_id = ?)
                    ",
                    $tableName

                ),
                [
                    $customerId,
                    $mapLayerId,
                ]
            );
        if (count($resultSet) === 0) {
            return [];
        }

        return json_decode($resultSet[0]?->json_agg);
    }
}
