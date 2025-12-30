<?php

declare(strict_types=1);

namespace Modules\Device\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;

/**
 * @DeviceConfiguration
 *
 * @property string $name
 * @property string $type
 * @property string $status
 * @property array $tags
 * @property array $variants
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class DeviceConfiguration extends Model implements DeviceConfigurationColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::DEVICE_CONFIGURATIONS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::TYPE,
        self::STATUS,
        self::TAGS,
        self::VARIANTS,
    ];

    protected $casts = [
        self::TAGS => 'array',
        self::VARIANTS => 'array',
    ];
}
