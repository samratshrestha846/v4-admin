<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant;
use Illuminate\Database\Eloquent\Model;

class SiteFollowUp extends Model implements SiteFollowUpColumnConstant
{
    public const STATUS_TO_DO = 'to_do';

    public const STATUS_COMPLETED = 'completed';

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = 'site_follow_ups';

    protected $fillable = [
        self::SITE_ID,
        self::SITE_CLASS,
        self::RUNOUT_DAYS_CALCULATED,
        self::GENERAL_NOTE,
        self::RAINGAUZE_NOTE,
        self::REVIEW_NOTE,
        self::LAST_FILL_DETECTED,
        self::STATUS,
    ];

    protected $casts = [
        self::LAST_FILL_DETECTED => 'date',
    ];
}
