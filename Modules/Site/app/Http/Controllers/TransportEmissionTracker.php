<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\TransportEmissionTrackerColumnConstant;
use App\Models\Site;
use App\Models\Supplement;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @TransportEmission
 *
 * @property int $id
 * @property int $site_id
 * @property int $transport_emission_id
 * @property int $supplement_id
 * @property CarbonInterface|null $date_refilled
 * @property string $batch_number
 * @property int $amount_refilled
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Supplement $supplement
 */
class TransportEmissionTracker extends Model implements TransportEmissionTrackerColumnConstant
{
    use HasFactory;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::SUPPLEMENT_ID,
        self::DATE_REFILLED,
        self::BATCH_NUMBER,
        self::AMOUNT_REFILLED,
        self::ASSOCIATED_TRANSPORT,
    ];

    protected $casts = [
        self::ASSOCIATED_TRANSPORT => 'array',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_ID);
    }

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, self::SUPPLEMENT_ID);
    }
}
