<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;

/**
 * @UserPreference
 */
class UserPreference extends Model
{
    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        'user_id',
        'key',
        'value',
    ];

    public function user(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class);
    }
}
