<?php

namespace Modules\CarbonCredit\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditColumnConstant;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteSupplement;

/**
 * @CarbonCredit
 *
 * @property int $id
 * @property int $site_id
 * @property CarbonInterface $date_calculated
 * @property object $ef_calc
 * @property object $baseline_em_calc
 * @property array $transport_emission_steps
 * @property object $electricity_emission
 * @property float $total_emfe
 * @property object $project_emissions
 * @property float $actual_emission
 * @property float $obtained_credit
 */
class CarbonCredit extends Model implements CarbonCreditColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::DATE_CALCULATED,
        self::EF_CALC,
        self::BASELINE_EM_CALC,
        self::TRANSPORT_EMISSION_STEPS,
        self::ELECTRICITY_EMISSION,
        self::TOTAL_EMFE,
        self::PROJECT_EMISSIONS,
        self::ACTUAL_EMISSION,
        self::OBTAINED_CREDIT,
    ];

    protected $casts = [
        self::DATE_CALCULATED => 'date',
        self::TRANSPORT_EMISSION_STEPS => 'array',
        self::EF_CALC => ['object'],

    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_ID, 'id');
    }

    public function scopeBetweenDates(Builder $builder, string $dateFrom, string $dateTo): Builder
    {
        return $builder->where(self::DATE_CALCULATED, '>=', $dateFrom)
            ->where(self::DATE_CALCULATED, '<=', $dateTo);
    }

    public function scopeCustomerPropertyId(Builder $builder, ?int $customerPropertyId = null): Builder
    {
        if (! is_null($customerPropertyId)) {
            $builder->whereHas('site', function (Builder $builder) use ($customerPropertyId) {
                $builder->where('customer_property_id', $customerPropertyId);
            });
        }

        return $builder;
    }

    public function scopeCustomerId(Builder $builder, ?int $customerId = null): Builder
    {
        if (! is_null($customerId)) {
            $builder->whereHas('site.customerProperty', function (Builder $builder) use ($customerId) {
                $builder->where('customer_id', $customerId);
            });
        }

        return $builder;
    }

    public function scopeSiteId(Builder $builder, ?int $siteId = null): Builder
    {
        if (! is_null($siteId)) {
            $builder->where(self::SITE_ID, $siteId);
        }

        return $builder;
    }

    public function siteSupplement(): BelongsTo
    {
        return $this->belongsTo(SiteSupplement::class, self::SITE_SUPPLEMENT_ID, SiteSupplement::ID);
    }
}
