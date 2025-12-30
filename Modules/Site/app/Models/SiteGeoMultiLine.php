<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\V1\SiteGeoLocationColumnConstant;
use Illuminate\Database\Eloquent\Model;

/**
 * @SiteGeoLine
 *
 * @property int $id
 * @property int $map_layer_id
 * @property int $device_id
 */
class SiteGeoMultiLine extends Model implements SiteGeoLocationColumnConstant
{
    use HasCustomerPropertyScope;

    protected $connection = DatabaseConnection::PGSQL->value;

    protected $table = DBTables::SITE_GEO_MULTI_LINES;

    protected $fillable = [
        self::MAP_LAYER_ID,
        self::CUSTOMER_PROPERTY_ID,
        self::GEOM,
        self::NAME,
    ];
}
