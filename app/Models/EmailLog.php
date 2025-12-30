<?php

namespace App\Models;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\EmailLogColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @EmailLog
 *
 * @property int $id
 * @property string $recipient
 * @property string $subject
 * @property string $error_message
 * @property bool $is_sent
 * @property string $status
 * @property string|null $type
 * @property int $attempt
 * @property CarbonInterface|null $sent_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property string|null $user_snapshot
 */
class EmailLog extends Model implements EmailLogColumnConstant
{
    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * @var array<string>
     */
    protected $fillable = [
        self::RECIPIENT,
        self::SUBJECT,
        self::ERROR_MESSAGE,
        self::IS_SENT,
        self::STATUS,
        self::SENT_AT,
        self::SENDER_SNAPSHOT,
        self::RECIPIENT_ID,
        self::RECIPIENT_TYPE,
        self::TYPE,
        self::ATTEMPT,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        self::SENT_AT => 'datetime',
        self::IS_SENT => 'boolean',
        self::SENDER_SNAPSHOT => 'object',
    ];

    public function recipient(): MorphTo
    {
        return $this->morphTo();
    }
}
