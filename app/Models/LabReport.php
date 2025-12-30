<?php

namespace App\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;

/**
 * @property int $id
 * @property string $summary
 * @property string $recommendation
 * @property string $status
 * @property string $analysed_by
 * @property string $published_by
 * @property string $read_by
 * @property string $read_at
 * @property int $customer_property_id
 * @property int $customer_id
 * @property string $customer_snapshot
 * @property int $no_of_sample_received
 * @property int $no_of_sample_analysed
 * @property string $report_date
 * @property string $job_reference
 * @property string $job_description
 * @property string $sample_condition
 * @property object $settings
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class LabReport extends Model implements LabReportColumnConstant
{
    use HasCustomerPropertyScope;

    protected $table = DBTables::LAB_REPORTS;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::SUMMARY,
        self::RECOMMENDATION,
        self::STATUS,
        self::ANALYSED_BY,
        self::PUBLISHED_BY,
        self::READ_AT,
        self::READ_BY,
        self::CUSTOMER_PROPERTY_ID,
        self::CUSTOMER_ID,
        self::CUSTOMER_SNAPSHOT,
        self::NO_OF_SAMPLE_RECEIVED,
        self::NO_OF_SAMPLE_ANALYSED,
        self::REPORT_DATE,
        self::JOB_REFERENCE,
        self::JOB_DESCRIPTION,
        self::SAMPLE_CONDITION,
        self::SETTINGS,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $casts = [
        self::ANALYSED_BY => 'object',
        self::PUBLISHED_BY => 'object',
        self::READ_BY => 'object',
        self::READ_AT => 'datetime',
        self::CUSTOMER_SNAPSHOT => 'object',
        self::REPORT_DATE => 'date',
        self::SETTINGS => 'object',
    ];

    public function labSamples(): HasMany
    {
        return $this->hasMany(LabSample::class, LabSampleColumnConstant::LAB_REPORT_ID);
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, self::CUSTOMER_ID);
    }
}
