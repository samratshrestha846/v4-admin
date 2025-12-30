<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PastureLabTestResultExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected array $defaultHeadings = [
        'Sample ID',
        'Date Collected',
        'Time Collected',
        'Sample Type',
        'Water Sample Kind',
        'Longitude',
        'Latitude',
        'Property',
        'Customer',
        'Site / Paddock',
        'uDose Number',
        'Product in uDOSER and dose/flow',
        'Region',
        'Sample Name',
        'Animal Specs / Notes',
        'Sample Taken By',
        'Date Received into Lab',
        'Date Started Prep',
        'Analysed Time',
        'Product',
        'Comments',
    ];

    protected array $dryTestHeadings = [
        'Dry Matter',
        'Protein',
        'Fat',
        'Ash',
        'NDF',
        'ADF',
        'Fibre',
        'Energy',
        'Calcium',
        'Phosphorus',
    ];

    protected array $freshTestHeadings = [
        'Moisture',
        'Protein Dry Basis',
        'Protein As Is',
        'Ash',
        'NDF',
        'ADF',
        'Fibre',
        'Energy',
    ];

    public function __construct(protected Builder $labSampleQuery) {}

    public function query(): Builder
    {
        return $this->labSampleQuery;
    }

    public function headings(): array
    {
        return array_merge($this->defaultHeadings, $this->dryTestHeadings, $this->freshTestHeadings);
    }

    public function map($row): array
    {
        $mappedData = [
            optional($row->labSample)->sample_id,
            optional($row->labSample->collected_datetime)->format('d-m-Y'),
            optional($row->labSample->collected_datetime)->format('H:i:s'),
            optional($row->labSample->labSampleType)->name,
            optional($row->labSample)->sample_kind,
            optional($row->labSample)->longitude,
            optional($row->labSample)->latitude,
            optional($row->labSample->site->customerProperty)->name,
            optional($row->labSample->site->customerProperty->customer)->business_name,
            optional($row->labSample->site)->name,
            optional($row->labSample->site->device)->serial_number,
            optional($row->labSample->udoseSetting)->supplement?->name.' '.optional($row->labSample->udoseSetting)->target_dose.'/'.optional($row->labSample->udoseSetting)->trigger_point,
            optional($row->labSample->site->customerProperty->region)->name,
            optional($row->labSample)->sample_id, // TODO: Need to verify this
            optional($row->labSample)->animal_specs,
            optional($row->labSample->sampleTakenBy)->first_name.' '.optional($row->labSample->sampleTakenBy)->last_name,
            optional($row->labSample)->received_datetime->format('d-m-Y'),
            optional($row->analysed_date_time)->format('d-m-Y'),
            optional($row->analysed_date_time)->format('H:i:s'),
            optional($row->labTestParam)->name, // TODO: Need to verify this
            $row->comments,
        ];

        $mappedData = array_merge($mappedData, $this->getDryTestData($row));

        return array_merge($mappedData, $this->getFreshTestData($row));
    }

    private function getDryTestData(mixed $row): array
    {
        $data = [];
        foreach ($this->dryTestHeadings as $key) {
            $data[] = $this->getValue(collect($row->results), Str::slug($key));
        }

        return $data;
    }

    private function getValue(Collection $parameter, string $key): ?string
    {
        return $parameter->firstWhere('key', $key)['result'] ?? '';
    }

    private function getFreshTestData(mixed $row): array
    {
        $data = [];
        foreach ($this->freshTestHeadings as $key) {
            $data[] = $this->getValue(collect($row->results), Str::slug($key));
        }

        return $data;
    }

    /**
     * @throws Exception
     */
    public function styles(Worksheet $sheet): void
    {
        $sheet->insertNewRowBefore(1);

        $sheet->mergeCells('V1:AE1');
        $sheet->setCellValue('V1', 'Dry Test');
        $sheet->getStyle('V1')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 14,
        ]);
        $sheet->getStyle('V1:AE1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('7BD3EA');
        $sheet->getStyle('V1:AE1')->getAlignment()->applyFromArray([
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ]);

        $sheet->mergeCells('AF1:AM1');
        $sheet->setCellValue('AF1', 'Fresh Test');
        $sheet->getStyle('AF1')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 14,
        ]);
        $sheet->getStyle('AF1:AM1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('A1EEBD');
        $sheet->getStyle('AF1:AM1')->getAlignment()->applyFromArray([
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ]);
        $sheet->getStyle('V2:AM2')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 12,
        ]);

        foreach (range('A', 'U') as $column) {
            $sheet->mergeCells($column.'1:'.$column.'2');
            $sheet->setCellValue($column.'1', $this->defaultHeadings[array_search($column, range('A', 'U'), true)]);
            $sheet->getStyle($column.'1:'.$column.'2')->getFont()->setBold(true);
            $sheet->getStyle($column.'1:'.$column.'2')->getAlignment()->applyFromArray([
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ]);
        }
    }
}
