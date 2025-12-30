<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Database\Factories\HortiCulture\UdoseAgSessionSummaryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;
use Modules\Horticulture\Models\Concerns\Traits\HasUDoseAgScope;

/**
 * @UdoseAgSessionSummary
 *
 * @property int $id
 * @property int $udose_ag_id
 * @property int $session_id
 * @property Carbon $started_at
 * @property Carbon $ended_at
 * @property int $water_flow
 * @property int $nutrient_flow
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int $fertilizer_id
 * @property int $paddock_id
 * @property int $block_id
 * @property int $sub_block_id
 * @property int $fertiliser_flow
 * @property int $customer_property_id
 * @property-read UDoseAg $udoseAg
 * @property-read Fertilizer $fertilizer
 * @property-read Paddock $paddock
 * @property-read Block $block
 * @property-read SubBlock $subBlock
 * @property-read CustomerProperty $customerProperty
 * @property-read ArmedMessage[] $armedMessages
 * @property-read UdoseAgStartMessage $sessionStart
 * @property-read UdoseAgEndOfRun $sessionEnd
 * @property-read UdoseAgRunningVolume[] $runningVolumes
 */
class UdoseAgSessionSummary extends Model implements UdoseAgSessionSummaryColumnConstant
{
    use HasFactory;
    use HasUDoseAgScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_SESSION_SUMMARY;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::SESSION_ID,
        self::STARTED_AT,
        self::ENDED_AT,
        self::WATER_FLOW,
        self::FERTILISER_FLOW,
        self::STATUS,
        self::FERTILIZER_ID,
        self::PADDOCK_ID,
        self::BLOCK_ID,
        self::SUB_BLOCK_ID,
        self::CUSTOMER_PROPERTY_ID,
    ];

    protected $casts = [
        self::STARTED_AT => 'datetime',
        self::ENDED_AT => 'datetime',
    ];

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): UdoseAgSessionSummaryFactory
    {
        return UdoseAgSessionSummaryFactory::new();
    }

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }

    public function fertilizer(): BelongsTo
    {
        return $this->belongsTo(Fertilizer::class, self::FERTILIZER_ID);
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

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID);
    }

    public function armedMessages(): HasMany
    {
        return $this->hasMany(ArmedMessage::class, ArmedMessage::UDOSE_AG_ID, self::UDOSE_AG_ID)
            ->where(ArmedMessage::SESSION_ID, $this->session_id);
    }

    public function armedMessage(): HasOne
    {
        return $this->hasOne(ArmedMessage::class, ArmedMessage::UDOSE_AG_ID, self::UDOSE_AG_ID)
            ->where(ArmedMessage::SESSION_ID, $this->session_id);
    }

    public function sessionStart(): HasOne
    {
        return $this->hasOne(UdoseAgStartMessage::class, UdoseAgStartMessage::UDOSE_AG_ID, self::UDOSE_AG_ID)
            ->where(UdoseAgStartMessage::SESSION_ID, $this->session_id);
    }

    public function sessionEnd(): HasOne
    {
        return $this->hasOne(UdoseAgEndOfRun::class, UdoseAgEndOfRun::UDOSE_AG_ID, self::UDOSE_AG_ID)
            ->where(UdoseAgEndOfRun::SESSION_ID, $this->session_id);
    }

    public function runningVolumes(): HasMany
    {
        return $this->hasMany(UdoseAgRunningVolume::class, UdoseAgRunningVolume::UDOSE_AG_ID, self::UDOSE_AG_ID)
            ->where(UdoseAgRunningVolume::SESSION_ID, $this->session_id);
    }
}
