<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\NotificationSettingColumnConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @NotificationSetting
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property array $preference
 * @property int $is_turned_on
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @method static insert(array $settings)
 */
class NotificationSetting extends Model implements NotificationSettingColumnConstant
{
    public const NOTIFICATION_SETTING_TYPE_ALARM = 'alarm';

    /**
     * TODO later on lets pick feature value from permissions table and do some notification enable
     */
    public const NOTIFICATION_SETTING_TYPE_JOB_CARD = 'Job card';

    public const NOTIFICATION_SETTING_TYPE_SALE_ORDERS = 'Sales order';

    public const NOTIFICATION_SETTING_TYPE_SITE_MAINTENANCE = 'Site Maintenance';

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::USER_ID,
        self::TYPE,
        self::PREFERENCE,
        self::IS_TURNED_ON,
    ];

    protected $casts = [
        self::PREFERENCE => 'array',
    ];

    public static function allSettings(): array
    {
        return [
            self::NOTIFICATION_SETTING_TYPE_ALARM,
            self::NOTIFICATION_SETTING_TYPE_JOB_CARD,
            self::NOTIFICATION_SETTING_TYPE_SALE_ORDERS,
            self::NOTIFICATION_SETTING_TYPE_SITE_MAINTENANCE,
        ];
    }

    public static function settingsForDitStaff(): array
    {
        return [
            self::NOTIFICATION_SETTING_TYPE_JOB_CARD,
            self::NOTIFICATION_SETTING_TYPE_SALE_ORDERS,
            self::NOTIFICATION_SETTING_TYPE_SITE_MAINTENANCE,
        ];
    }
}
