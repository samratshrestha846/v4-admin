<?php

namespace App\Services\RequestServices;

use App\Criterias\AssetUsageReportRequestCriteria;
use App\Http\Requests\AssetUsageReport\AssetUsageReportRequestDTO;
use App\Repositories\AssetUsageReport\AssetUsageReportInterface;
use Illuminate\Database\Eloquent\Builder;

class AssetUsageReportService
{
    public function __construct(protected AssetUsageReportInterface $assetUsageReportInterface) {}

    public function getAssets(AssetUsageReportRequestDTO $requestDTO): Builder
    {
        return $this->assetUsageReportInterface->getExportQuery(
            closure: function ($builder) {
                $builder->with(['site.customerProperty.customer']);
            },
            criterias: new AssetUsageReportRequestCriteria($requestDTO)
        );
    }
}
