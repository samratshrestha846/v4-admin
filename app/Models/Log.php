<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\LogColumnConstant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Auth\Models\User;

class Log extends Model implements LogColumnConstant
{
    public const TYPE_TO_VERB = [
        self::TYPE_CREATE => 'created',
        self::TYPE_UPDATE => 'updated',
        self::TYPE_DELETE => 'deleted',
    ];

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $casts = [
        self::NEW_VALUE => 'array',
        self::OLD_VALUE => 'array',
    ];

    protected $fillable = [
        self::MODEL_TYPE,
        self::MODEL_ID,
        self::OLD_VALUE,
        self::NEW_VALUE,
        self::DESCRIPTION,
        self::TYPE,
        self::USER_ID,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = [
        'message',
    ];

    public function user(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class)->select('id', 'first_name', 'last_name');
    }

    public function getMessageAttribute(): ?string
    {
        if (in_array($this->attributes['type'], array_flip(self::TYPE_TO_VERB), true)) {
            $name = $this->user->first_name.' '.$this->user->last_name;

            return $name.' '.self::TYPE_TO_VERB[$this->attributes['type']].' a '.$this->attributes['model_type'];
        }

        return null;
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }
}
