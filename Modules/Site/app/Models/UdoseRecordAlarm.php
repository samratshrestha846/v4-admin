<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Setting\Models\AlarmType;

/**
 * @UdoseRecordAlarm
 *
 * @property-read Attribute $messageDate
 */
class UdoseRecordAlarm extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_RECORD_ALARMS;

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString()
        );
    }

    public function alarmType(): BelongsTo
    {
        return $this->belongsTo(AlarmType::class, 'error_code', 'alarm_code');
    }
}
