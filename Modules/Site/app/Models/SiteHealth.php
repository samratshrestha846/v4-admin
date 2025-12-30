<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\SiteHealthColumnConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @SiteHealth
 */
class SiteHealth extends Model implements SiteHealthColumnConstant
{
    protected $table = DBTables::SITE_HEALTHS;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::SITE_ID,
        self::BATTERY_VOLTAGE,
        self::SOLAR_VOLTAGE,
        self::MESSAGE_DATE,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString()
        );
    }
}
