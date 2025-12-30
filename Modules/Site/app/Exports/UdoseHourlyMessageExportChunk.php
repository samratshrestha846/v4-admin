<?php

namespace Modules\Site\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Site\Http\Requests\UDoseSite\UdoseHourlyMessageRequestDTO;
use Modules\Site\Services\RequestServices\UdoseHourlyMessageExportRequestService;

/**
 * @UdoseReportExport
 */
class UdoseHourlyMessageExportChunk implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(protected UdoseHourlyMessageRequestDTO $requestDTO) {}

    public function headings(): array
    {
        return [
            'Customer Property Name',
            'Site Name',
            'Site Number',
            'Water Flow',
            'Nutrient Flow',
            'Message Date',
            'Timezone',
        ];
    }

    public function query(): Builder
    {
        /** @var UdoseHourlyMessageExportRequestService $udoseReportExportRequestService */
        $udoseReportExportRequestService = App::make(UdoseHourlyMessageExportRequestService::class);

        return $udoseReportExportRequestService->exportReport($this->requestDTO);
    }

    public function map($row): array
    {
        return [
            $row->site?->customerProperty?->name,
            $row->name,
            $row->site_number,
            $row->water_flow,
            $row->nutrient_flow,
            Carbon::createFromDate($row->message_date)->timeZone($this->requestDTO->timeZone)->format('Y-m-d H:i:s'),
            $this->requestDTO->timeZone,
        ];
    }
}
