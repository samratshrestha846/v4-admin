<?php

namespace Modules\Setting\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;
use Modules\Setting\Enums\UdoseStopReasonStatus;
use Modules\Setting\Models\Concerns\ColumnConstants\UdoseStopReasonColumnConstant;
use Modules\Setting\Models\Concerns\Scopes\UdoseStopReasonScope;
use Modules\Site\Models\Site;

/**
 * Class UdoseStopReason
 *
 * @extends Model<UdoseStopReason>
 *
 * @property int $id
 * @property int $site_id
 * @property int $user_id
 * @property string $reason
 * @property string $notes
 * @property UdoseStopReasonStatus $status
 * @property CarbonInterface|null $command_sent_at
 * @property CarbonInterface|null $acknowledge_at
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 * @property Site $site
 * @property User $user
 */
class UdoseStopReason extends Model implements UdoseStopReasonColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    use UdoseStopReasonScope;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::REASON,
        self::NOTES,
        self::STATUS,
        self::COMMAND_SENT_AT,
        self::ACKNOWLEDGE_AT,
        self::USER_ID,
    ];

    /**
     * @return BelongsTo<Site>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }

    /**
     * @return BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            self::STATUS => UdoseStopReasonStatus::class,
            self::COMMAND_SENT_AT => 'datetime',
            self::ACKNOWLEDGE_AT => 'datetime',
        ];
    }
}
