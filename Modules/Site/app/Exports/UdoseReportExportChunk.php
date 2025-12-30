<?php

namespace Modules\Site\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequestDTO;
use Modules\Site\Services\RequestServices\UdoseReportExportRequestService;

/**
 * @UdoseReportExport
 */
class UdoseReportExportChunk implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    protected array $extraHeadings = [
        'supplement_name' => 'Supplement Name',
        'customer' => 'Customer',
        'property' => 'Property',
        'rainfall' => 'Rainfall',
        'identifier' => 'Identifier',
        'region' => 'Region',

    ];

    protected array $defaultHeadings = [
        'Site Name',
        'Site Number',
        'Service Type',
        'Message Date',
        'Water Flow',
        'Nutrient Flow',
        'Target Dose',
        'Trigger Point',
        'Latitude',
        'Longitude',
    ];

    public function __construct(protected UdoseReportRequestDTO $requestDTO, protected array $requestColumns = []) {}

    public function headings(): array
    {
        $this->setHeadings();

        return $this->defaultHeadings;
    }

    public function setHeadings(): void
    {
        foreach ($this->requestColumns as $requestColumn) {
            if (isset($this->extraHeadings[$requestColumn])) {
                $this->defaultHeadings[] = $this->extraHeadings[$requestColumn];
            }
        }
    }

    public function query(): Builder
    {
        $udoseReportExportRequestService = App::make(UdoseReportExportRequestService::class);

        return $udoseReportExportRequestService->exportReport($this->requestDTO);
    }

    public function map($row): array
    {
        $mappedData = [
            $row->name,
            $row->site_number,
            $row->credit_type,
            $row->message_date,
            $row->water_flow,
            $row->nutrient_flow,
            $row->target_dose,
            $row->trigger_point,
            $row->latitude,
            $row->longitude,
        ];

        if (isset($row->supplement_name)) {
            $mappedData[] = $row->getSupplementNamesAttribute();
        }

        if (isset($row->customer)) {
            $mappedData[] = $row->customer;
        }

        if (isset($row->property)) {
            $mappedData[] = $row->property;
        }

        if (isset($row->rainfall)) {
            $mappedData[] = $row->rainfall;
        }

        if (isset($row->identifier)) {
            $mappedData[] = $row->identifier;
        }

        if (isset($row->region)) {
            $mappedData[] = $row->region;
        }

        return $mappedData;
    }
}
