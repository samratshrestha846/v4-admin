<?php

namespace App\Models;

use App\AwsWrapper;
use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\UdoseRecordSetting;

/**
 * @LabSample
 *
 * @property int $id
 * @property string|null $sample_id
 * @property int $site_id
 * @property int $customer_property_id
 * @property int $lab_sample_type_id
 * @property string $sample_kind
 * @property CarbonInterface|null $collected_datetime
 * @property int $sample_taken_by
 * @property CarbonInterface|null $received_datetime
 * @property int $udose_setting_id
 * @property string $latitude
 * @property string $longitude
 * @property string $animal_specs
 * @property string $paddock
 * @property string|null $grass_species
 * @property string|null $file
 * @property string|null $comments
 * @property int|null $lab_report_id
 * @property object|null $default_test_parameters
 */
class LabSample extends Model implements LabSampleColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::SITE_ID,
        self::CUSTOMER_PROPERTY_ID,
        self::LAB_SAMPLE_TYPE_ID,
        self::SAMPLE_KIND,
        self::COLLECTED_DATETIME,
        self::SAMPLE_TAKEN_BY,
        self::RECEIVED_DATETIME,
        self::UDOSE_SETTING_ID,
        self::LATITUDE,
        self::LONGITUDE,
        self::ANIMAL_SPECS,
        self::PADDOCK,
        self::SAMPLE_ID,
        self::GRASS_SPECIES,
        self::FILE,
        self::COMMENTS,
        self::LAB_REPORT_ID,
        self::LAB_TEST_PARAM_ID,
        self::DEFAULT_TEST_PARAMETERS,
    ];

    protected $casts = [
        self::COLLECTED_DATETIME => 'datetime',
        self::RECEIVED_DATETIME => 'datetime',
        self::DEFAULT_TEST_PARAMETERS => 'object',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = ['file_url'];

    public function labSampleType(): BelongsTo
    {
        return $this->belongsTo(LabSampleType::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function sampleTakenBy(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class, 'sample_taken_by');
    }

    public function udoseSetting(): BelongsTo
    {
        return $this->belongsTo(UdoseRecordSetting::class, 'udose_setting_id');
    }

    public function getFileUrlAttribute(): ?string
    {
        $fileUrl = null;
        $awsWrapper = new AwsWrapper;
        if (! is_null($this->file)) {
            $fileUrl = $awsWrapper->getFileUrl($this->file);
        }

        return $fileUrl;
    }

    public function labTestResults(): HasMany
    {
        return $this->hasMany(LabTestResult::class, 'lab_sample_id', 'id');
    }

    public function labTestResult(): HasOne
    {
        return $this->hasOne(LabTestResult::class, 'lab_sample_id', 'id')->latestOfMany();
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, 'customer_property_id');
    }

    public function labTestParam(): BelongsTo
    {
        return $this->belongsTo(LabTestParam::class, self::LAB_TEST_PARAM_ID, 'id');
    }

    public function scopeForRole(Builder $builder): Builder
    {
        /** @var User $authUser */
        $authUser = auth()->user();
        if (! $authUser->hasAnyRole(
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER
        )) {
            $customerPropertyIds = $authUser->customerProperties->pluck('id')->toArray();
            $builder->whereIn('customer_property_id', $customerPropertyIds);
        }

        return $builder;
    }

    public function customer(): HasOneThrough
    {
        return $this->hasOneThrough(Customer::class, CustomerProperty::class, 'id', 'id', 'customer_property_id',
            'customer_id');
    }
}
