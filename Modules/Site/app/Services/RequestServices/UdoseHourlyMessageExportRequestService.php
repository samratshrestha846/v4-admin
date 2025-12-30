<?php

namespace Modules\Site\Services\RequestServices;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Http\Requests\UDoseSite\UdoseHourlyMessageRequestDTO;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordHourRepositoryInterface;

class UdoseHourlyMessageExportRequestService extends BaseRequestService
{
    public function __construct(protected UDoseRecordHourRepositoryInterface $doseRecordHourRepository) {}

    public function exportReport(UdoseHourlyMessageRequestDTO $requestDTO): Builder
    {
        return $this->doseRecordHourRepository->getHourlyMessageWithSiteQuery(function (Builder $builder) use ($requestDTO) {
            $builder->with('site.customerProperty.customer');
            if ($requestDTO->dateFrom) {
                $builder->whereDate('message_date', '>=', $requestDTO->dateFrom);
            }
            if ($requestDTO->dateTo) {
                $builder->whereDate('message_date', '<=', $requestDTO->dateTo);
            }

            if ($requestDTO->siteIds) {
                $builder->whereIn('site_id', $requestDTO->siteIds);
            }

            if ($requestDTO->customerPropertyIds) {
                $builder->whereIn('customer_property_id', $requestDTO->customerPropertyIds);
            }

        });
    }
}
