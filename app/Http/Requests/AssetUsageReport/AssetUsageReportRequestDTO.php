<?php

namespace App\Http\Requests\AssetUsageReport;

class AssetUsageReportRequestDTO
{
    public function __construct(
        public ?string $reportDate = null,
        public ?string $customer_id = null,
        public ?string $customer_property_id = null
    ) {}
}
