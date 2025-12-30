<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;

/**
 * @LabTestResult
 *
 * @property int $id
 * @property int $lab_sample_id
 * @property int $lab_test_param_id
 * @property int $analysed_by
 * @property bool $is_published
 * @property array $published_by
 * @property CarbonInterface $analysed_date_time
 * @property array $results
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class LabTestResult extends Model implements LabTestResultColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::LAB_SAMPLE_ID,
        self::ANALYSED_BY,
        self::ANALYSED_DATE_TIME,
        self::RESULTS,
        self::IS_PUBLISHED,
        self::PUBLISHED_BY,
        self::LAB_ID,
        self::COMMENTS,
    ];

    protected $casts = [
        self::ANALYSED_DATE_TIME => 'datetime',
        self::RESULTS => 'array',
        self::IS_PUBLISHED => 'boolean',
        self::PUBLISHED_BY => 'object',
    ];

    protected $attributes = [
        self::LAB_ID => 1,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function labSample(): BelongsTo
    {
        return $this->belongsTo(LabSample::class, self::LAB_SAMPLE_ID);
    }

    public function analysedBy(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class, self::ANALYSED_BY);
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class, self::LAB_ID);
    }
}
