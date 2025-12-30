<?php

namespace App\Criterias;

use App\Http\Requests\HealthCheck\HealthCheckListDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class SiteHealthCheckResultCriteria implements CriteriaInterface
{
    public function __construct(protected HealthCheckListDTO $healthCheckListDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->healthCheckListDTO->search) {
            $builder->where('name', 'like', '%'.$this->healthCheckListDTO->search.'%')
                ->orWhereHas('latestSiteHealthCheckResult', function ($query) {
                    $query->where('health_message', 'like', '%'.$this->healthCheckListDTO->search.'%')
                        ->orWhere('health_status', 'like', '%'.$this->healthCheckListDTO->search.'%');
                });
        }

        if ($this->healthCheckListDTO->customerPropertyId) {
            $builder->where('customer_property_id', $this->healthCheckListDTO->customerPropertyId);
        }

        return $builder->whereIn('site_health_check_results.id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('site_health_check_results')
                ->groupBy('site_id');
        })->orderByDesc('site_health_check_results.created_at');
    }
}
