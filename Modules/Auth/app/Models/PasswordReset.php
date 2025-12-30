<?php

declare(strict_types=1);

namespace Modules\Auth\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\Concerns\ColumnConstants\PasswordResetColumnConstant;

/**
 * @PasswordReset
 *
 * @property int $id
 * @property string $email
 * @property string $token
 * @property Carbon $created_at
 */
class PasswordReset extends Model implements PasswordResetColumnConstant
{
    public $timestamps = false;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $fillable = [
        self::EMAIL,
        self::TOKEN,
        'created_at',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            $model->setCreatedAt($model->freshTimestamp());
        });
    }
}
