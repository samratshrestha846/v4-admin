<?php

namespace App\Http\Requests\LabReport;

class LabReportListRequestDTO
{
    public function __construct(
        public ?string $search,
        public int $pageSize,
        public ?string $status,
        public ?int $labSampleId
    ) {}
}
