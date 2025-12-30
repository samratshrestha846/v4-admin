<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Models\Relations\UDoseSiteRelations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Observers\SiteObserver;

class UDoseSite extends Site
{
    use UDoseSiteRelations;

    protected $attributes = [self::INSTALLATION_TYPE => Constants::CONFIGURATION_UDOSE];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = ['water_flow_check'];

    public static function boot(): void
    {
        parent::boot();
        self::observe(SiteObserver::class);
    }

    public function scopeAccessRole(Builder $query): Builder
    {
        $authUser = auth()->user();

        if (! $authUser->hasAnyRole([
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER,
            RoleConstants::ROLE_CUSTOMER,
        ])) {
            $customerProperties = $authUser->customerProperties;
            if ($customerProperties->count() > 0) {
                $query->whereIn(self::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('customer_property_id')->toArray());
            }
        }
        if ($authUser->hasRole(RoleConstants::ROLE_CUSTOMER)) {
            $customerProperties = CustomerProperty::where(CustomerProperty::CUSTOMER_ID, $authUser->customer_id)->get();
            $query->whereIn(self::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('id')->toArray());
        }

        return $query;
    }

    protected function waterFlowCheck(): Attribute
    {
        return Attribute::make(get: fn () => $this->getWaterFlowStatus());
    }

    protected function getWaterFlowStatus(): array
    {
        $healthCheckConfiguration = $this->healthCheckConfiguration;

        if (! $healthCheckConfiguration || ! isset($healthCheckConfiguration->configuration)) {
            return ['status' => false, 'message' => 'Health check configuration is missing.'];
        }

        $configuration = $healthCheckConfiguration->configuration;

        if (! property_exists($configuration, 'min_water_flow') || ! property_exists($configuration, 'min_water_flow_threshold')) {
            return ['status' => false, 'message' => 'Required water flow properties are missing in the configuration.'];
        }

        if (! $configuration->min_water_flow) {
            return ['status' => false, 'message' => 'Water flow check is not enabled.'];
        }

        $threshold = $configuration->min_water_flow_threshold;

        $averageWaterFlow = $this->udoseRecordTwentyFourHours()
            ->where('message_date', '>=', now()->subDays(14))
            ->where('water_flow', '!=', 0)
            ->avg('water_flow');

        if ($averageWaterFlow < $threshold) {
            return [
                'status' => true,
                'message' => "Average water flow ($averageWaterFlow) is below the acceptable threshold ($threshold).",
            ];
        }

        return ['status' => false, 'message' => null];
    }
}
