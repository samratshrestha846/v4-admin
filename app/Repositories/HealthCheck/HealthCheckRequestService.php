<?php

namespace App\Repositories\HealthCheck;

use App\Criterias\SiteHealthCheckResultCriteria;
use App\Http\Requests\HealthCheck\HealthCheckListDTO;
use App\Http\Resources\HealthCheck\HealthCheckResultResource;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;

class HealthCheckRequestService extends BaseRequestService
{
    public function __construct(
        protected HealthCheckInterface $healthCheckInterface,
        protected UDoseSiteRepositoryInterface $udoseInterface)
    {
        $this->jsonResource = new HealthCheckResultResource([]);
    }

    public function getList(HealthCheckListDTO $healthCheckListDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->udoseInterface->getPaginated(
            $healthCheckListDTO->pageSize,
            function (Builder $builder) {
                $builder->select(['sites.id', 'sites.name', 'sites.customer_property_id', 'site_health_check_results.*'])
                    ->join('site_health_check_results', 'sites.id', '=', 'site_health_check_results.site_id');
            },
            new SiteHealthCheckResultCriteria($healthCheckListDTO)
        ));
    }

    public function updateOrCreateRecord(int $id, array $attributes): Model|JsonResource
    {
        return $this->toJsonResource($this->healthCheckInterface->updateOrCreate(['site_id' => $id], $attributes));
    }
}
