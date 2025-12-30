<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DungLabTestResultExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected array $defaultHeadings = [
        'Sample ID',
        'Date Collected',
        'Time Collected',
        'Sample Type',
        'Longitude',
        'Latitude',
        'Property',
        'Customer',
        'Site / Paddock',
        'uDose Number',
        'Product in uDOSER and dose/flow',
        'Region',
        'Sample Name',
        'Grass Species',
        'Animal Specs',
        'Sample Taken By',
        'Date Received into Lab',
        'Date Started Prep',
        'Analysed Time',
        'Comments',
        'Freshness Score',
        'Faecal Score',
        'Weight (Before Oven)',
        'Tray Weight',
        'Dry matter',
        'Dry matter (Moisture)',
        'FDM',
        'OM',
        'Ammonia',
        'Nitrogen',
        'Phosphorus',
        'Potassium',
    ];

    public function __construct(protected Builder $labSampleQuery) {}

    public function query(): Relation|Builder|QueryBuilder
    {
        return $this->labSampleQuery;
    }

    public function headings(): array
    {
        return $this->defaultHeadings;
    }

    public function map($row): array
    {
        $mappedData = [
            optional($row->labSample)->sample_id,
            optional($row->labSample->collected_datetime)->format('d-m-Y'),
            optional($row->labSample->collected_datetime)->format('H:i:s'),
            optional($row->labSample->labSampleType)->name,
            optional($row->labSample)->longitude,
            optional($row->labSample)->latitude,
            optional($row->labSample?->site?->customerProperty)->name,
            optional($row->labSample?->site?->customerProperty?->customer)->business_name,
            optional($row->labSample?->site)->name,
            optional($row->labSample?->site?->device)->serial_number,
            optional($row->labSample?->udoseSetting)?->supplement?->name.' '.optional($row->labSample->udoseSetting)->target_dose.'/'.optional($row->labSample->udoseSetting)->trigger_point,
            optional($row->labSample?->site?->customerProperty?->region)->name,
            optional($row->labSample)->sample_id, // TODO: Need to verify this
            optional($row->labSample)->grass_species,
            optional($row->labSample)->animal_specs,
            optional($row->labSample?->sampleTakenBy)->first_name.' '.optional($row->labSample->sampleTakenBy)->last_name,
            optional($row->labSample)->received_datetime?->format('d-m-Y'),
            optional($row->analysed_date_time)?->format('d-m-Y'),
            optional($row->analysed_date_time)?->format('H:i:s'),
            $row->comments,
        ];

        return array_merge($mappedData, $this->getResultData($row));
    }

    protected function getResultData(mixed $row): array
    {
        $resultKeys = [
            'freshness_score',
            'faecal_score',
            'weight_before_oven',
            'tray_weight',
            'dry_matter',
            'dry_matter_moisture',
            'fdm',
            'om',
            'ammonia',
            'nitrogen',
            'phosphorus',
            'potassium',
        ];

        $mappedData = [];
        foreach ($resultKeys as $key) {
            $mappedData[] = $this->getValue(collect($row->results), $key);
        }

        return $mappedData;
    }

    private function getValue(Collection $parameter, string $key)
    {
        return $parameter->firstWhere('key', $key)['result'] ?? '';
    }

    public function styles(Worksheet $sheet): void
    {
        $sheet->getStyle('A1:AF1')->getFont()->setBold(true)->setSize(14);
    }
}
