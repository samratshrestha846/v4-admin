<?php

declare(strict_types=1);

namespace Modules\Auth\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\Concerns\ColumnConstants\UserVerificationColumnConstant;

/**
 * @UserVerification
 *
 * @property int $id
 * @property int $user_id
 * @property string $code
 * @property string $token
 * @property Carbon $expires_at
 */
class UserVerification extends Model implements UserVerificationColumnConstant
{
    public $timestamps = false;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::USER_ID,
        self::CODE,
        self::TOKEN,
        self::EXPIRES_AT,
    ];

    protected $casts = [
        self::EXPIRES_AT => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, self::USER_ID, UserColumnConstant::ID);
    }
}
