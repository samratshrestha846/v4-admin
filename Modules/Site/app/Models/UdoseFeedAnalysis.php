<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @UdoseFeedAnalysis
 *
 * @property int $id
 * @property int $site_id
 * @property CarbonInterface $date
 * @property int $udose_record_setting_id
 * @property int $udose_record_twenty_four_hour_id
 * @property int|float $nutrient_in_gram
 * @property object $breakdowns
 * @property int|null $livestock_count
 * @property int|null $site_supplement_id
 * @property CarbonInterface $created_at
 */
class UdoseFeedAnalysis extends Model
{
    public $timestamps = false;

    protected $table = 'udose_feed_analysis';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        'site_id',
        'date',
        'udose_record_setting_id',
        'udose_record_twenty_four_hour_id',
        'nutrient_in_gram',
        'breakdowns',
        'cost_breakdowns',
        'livestock_count',
        'site_supplement_id',
        'created_at',
    ];

    protected $casts = [
        'date' => 'date',
        'breakdowns' => 'object',
        'created_at' => 'datetime',
        'cost_breakdowns' => 'object',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->setCreatedAt(Carbon::now());
        });
    }

    public function udoseSetting(): BelongsTo
    {
        return $this->belongsTo(UdoseRecordSetting::class, 'udose_record_setting_id');
    }

    public function udoseTwentyFourHour(): BelongsTo
    {
        return $this->belongsTo(UdoseRecordTwentyFourHour::class, 'udose_record_twenty_four_hour_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function siteSupplement(): BelongsTo
    {
        return $this->belongsTo(SiteSupplement::class, 'site_supplement_id', SiteSupplement::ID);
    }
}
