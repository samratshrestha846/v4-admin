<?php

declare(strict_types=1);

namespace Modules\Auth\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\Concerns\ColumnConstants\LoginPlatformColumnConstant;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;

/**
 * @LoginPlatformRepository
 *
 * @property int $id
 * @property int $user_id
 * @property string $platform
 * @property string $ip_address
 * @property string $user_agent
 * @property CarbonInterface $created_at
 */
class LoginPlatform extends Model implements LoginPlatformColumnConstant
{
    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::USER_ID,
        self::PLATFORM,
        self::IP_ADDRESS,
        self::USER_AGENT,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            LoginPlatformColumnConstant::USER_ID,
            UserColumnConstant::ID
        );
    }

    public function scopeUserId(Builder $query, ?int $userId = null): Builder
    {
        if (! is_null($userId)) {
            return $query->where(LoginPlatformColumnConstant::USER_ID, $userId);
        }

        return $query;
    }
}
