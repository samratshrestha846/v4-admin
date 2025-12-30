<?php

declare(strict_types=1);

namespace Modules\Device\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;

/**
 * @StockType
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $status
 */
class StockType extends Model implements StockTypeColumnConstant
{
    public $timestamps = false;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::STOCK_TYPES;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::SLUG,
        self::STATUS,
    ];
}
