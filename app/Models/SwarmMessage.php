<?php

namespace App\Models;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\SwarmMessageColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @SwarmMessage
 *
 * @property int $site_id
 * @property int $device_id
 * @property int $packet_id
 * @property string $payload_message
 * @property CarbonInterface|null $processed_at
 * @property CarbonInterface|null $message_original_date
 */
class SwarmMessage extends Model implements SwarmMessageColumnConstant
{
    protected $table = DBTables::SWARM_MESSAGES;

    protected $fillable = [
        self::SITE_ID,
        self::DEVICE_ID,
        self::PACKET_ID,
        self::PAYLOAD_MESSAGE,
        self::PROCESSED_AT,
        self::MESSAGE_ORIGINAL_DATE,
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
