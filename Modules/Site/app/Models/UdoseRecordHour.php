<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\UdoseRecordHourColumnConstant;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @UdoseRecordHour
 *
 * @property int $id
 * @property int $site_id
 * @property int $water_flow
 * @property int $nutrient_flow
 * @property int $status_code
 * @property CarbonInterface|null $message_date
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read string $statusMessage
 * @property-read Attribute $messageDate
 */
class UdoseRecordHour extends Model implements UdoseRecordHourColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_RECORD_HOURS;

    protected $fillable = [
        self::SITE_ID,
        self::WATER_FLOW,
        self::NUTRIENT_FLOW,
        self::STATUS_CODE,
        self::MESSAGE_DATE,
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = [
        'status_message',
    ];

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString()
        );
    }

    public function getStatusMessageAttribute(): string
    {
        return match ($this->attributes[self::STATUS_CODE]) {
            Constants::STATUS_CODE_STOPPED => 'Site is in Stopped mode.',
            Constants::STATUS_CODE_RUNNING => 'Site is in Running mode.',
            Constants::STATUS_CODE_ALARMED => 'Site is in Alarmed mode.',
            default => 'Site status Unknown.',
        };
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }
}
