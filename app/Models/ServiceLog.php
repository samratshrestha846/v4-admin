<?php

namespace App\Models;

use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;
use Modules\Site\Models\SiteFollowUp;

class ServiceLog extends Model implements ServiceLogColumnConstant
{
    public const STATUS_COMPLETED = 'completed';

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::SITE_ID,
        self::FOLLOW_UP_ID,
        self::USER_ID,
        self::STATUS,
        self::DATE,
        self::ARRIVAL_TIME,
        self::DEPARTURE_TIME,
        self::NOTES,
    ];

    protected $casts = [
        self::DATE => 'date:Y-m-d',
    ];

    public function followUp(): BelongsTo
    {
        return $this->belongsTo(SiteFollowUp::class, self::FOLLOW_UP_ID);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_ID);
    }

    public function maintainer(): BelongsTo
    {
        return $this->setConnection('auth_db')->belongsTo(User::class, self::USER_ID);
    }

    protected function arrivalTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('H:i:s', strtotime($value)),
            set: fn ($value) => date('H:i:s', strtotime($value)),
        );
    }

    protected function departureTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('H:i:s', strtotime($value)),
            set: fn ($value) => date('H:i:s', strtotime($value)),
        );
    }
}
