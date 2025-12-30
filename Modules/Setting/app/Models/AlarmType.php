<?php

declare(strict_types=1);

namespace Modules\Setting\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;
use Modules\Setting\Models\Concerns\Scopes\AlarmTypeScope;

/**
 * @property int $id
 * @property string $severity_level
 * @property string $alarm_code
 * @property string $description
 * @property string $actual_cause
 * @property string $possible_cause
 * @property bool $can_auto_restart
 * @property string $potential_actions
 * @property string $status
 * @property int $ignorable_weight
 * @property string $visible_to_customers
 */
class AlarmType extends Model implements AlarmTypeColumnConstant
{
    use AlarmTypeScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::ALARM_TYPES;

    protected $fillable = [
        self::SEVERITY_LEVEL,
        self::ALARM_CODE,
        self::DESCRIPTION,
        self::POTENTIAL_ACTIONS,
        self::STATUS,
        self::VISIBLE_TO_CUSTOMERS,
        self::ACTUAL_CAUSE,
        self::POSSIBLE_CAUSE,
        self::CAN_AUTO_RESTART,
        self::IGNORABLE_WEIGHT,
    ];

    protected $hidden = ['created_at', 'updated_at'];
}
