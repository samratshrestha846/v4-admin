<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionCommandColumnConstant;
use Modules\Horticulture\Models\Concerns\Traits\HasUDoseAgScope;
use Modules\Horticulture\Observers\UDoseAgSessionCommandObserver;

/**
 * @Block
 *
 * @property int $id
 * @property int $udose_ag_id
 * @property string $type
 * @property array $command_parameters
 * @property int $customer_property_id
 * @property int $paddock_id
 * @property int $bock_id
 * @property int $sub_block_id
 * @property int $fertilizer_id
 */
class UDoseAgSessionCommand extends Model implements UdoseAgSessionCommandColumnConstant
{
    use HasUDoseAgScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_SESSION_COMMANDS;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::TYPE,
        self::COMMAND_PARAMETERS,
        self::CUSTOMER_PROPERTY_ID,
        self::PADDOCK_ID,
        self::BLOCK_ID,
        self::SUB_BLOCK_ID,
        self::FERTILIZER_ID,
        self::COMMANDER_ID,
        self::REQUEST_MESSAGE,
    ];

    protected $casts = [
        self::COMMAND_PARAMETERS => 'array',
    ];

    public static function boot(): void
    {
        parent::boot();
        self::observe(UDoseAgSessionCommandObserver::class);
    }

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class, self::UDOSE_AG_ID);
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID);
    }

    public function paddock(): BelongsTo
    {
        return $this->belongsTo(Paddock::class, self::PADDOCK_ID);
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class, self::BLOCK_ID);
    }

    public function subBlock(): BelongsTo
    {
        return $this->belongsTo(SubBlock::class, self::SUB_BLOCK_ID);
    }

    public function fertilizer(): BelongsTo
    {
        return $this->belongsTo(Fertilizer::class, self::FERTILIZER_ID);
    }

    public function udoseAgSiteActivity(): HasOne
    {
        return $this->hasOne(UDoseAgSiteActivity::class, 'udose_ag_session_command_id', self::ID);
    }
}
