<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LabTestResultExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    private Worksheet $worksheet;

    private array $defaultHeadings = [
        [
            'pH Probe',
            'Total Nitrogen',
            'Total Phosphorus',
            'Hardness',
        ],
        [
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
            'pH',
            'Electrical Conductivity (EC)',
            'Total Dissolved Solids (TDS)',
            'Temperature',
            'Salinity',
            'Nitrogen Range',
            'Nitrogen Dilution',
            'Nitrogen (N)',
            'Actual Nitrogen (N)',
            'Expected Nitrogen (N)',
            '% of Expected Nitrogen (N)',
            'Phosphorus Range',
            'Phosphorus Dilution',
            'Phosphorus (P)',
            'Actual Phosphorus (P)',
            'Expected Phosphorus (P)',
            '% of Expected Phosphorus (P)',
            'Calcium Hardness',
            'Magnesium Hardness',
            'Total Hardness',
            'Alkalinity',
            'Ammonia',
            'Calcium',
            'Chloride',
            'Cobalt',
            'Copper',
            'Magnesium',
            'Manganese',
            'Nitrate',
            'Zinc',
            'Selenium',

        ],
    ];

    private array $resultKeys = [
        'calcium_hardness',
        'magnesium_hardness',
        'total_hardness',
        'alkalinity',
        'ammonia',
        'calcium',
        'chloride',
        'cobalt',
        'copper',
        'magnesium',
        'manganese',
        'nitrate',
        'zinc',
        'selenium',
    ];

    private array $cellMerges = [
        'A' => 'Sample ID', 'B' => 'Date Collected', 'C' => 'Time Collected', 'D' => 'Sample Type', 'E' => 'Water Sample Kind', 'F' => 'Longitude', 'G' => 'Latitude', 'H' => 'Property', 'I' => 'Customer', 'J' => 'Site / Paddock', 'K' => 'uDose Number', 'L' => 'Product in uDOSER and dose/flow', 'M' => 'Region', 'N' => 'Sample Name', 'O' => 'Animal Specs / Notes', 'P' => 'Sample Taken By', 'Q' => 'Date Received into Lab', 'R' => 'Date Started Prep', 'S' => 'Analysed Time', 'T' => 'Product', 'U' => 'Comments',
        'AP' => 'Alkalinity', 'AQ' => 'Ammonia', 'AR' => 'Calcium', 'AS' => 'Chloride', 'AT' => 'Cobalt', 'AU' => 'Copper', 'AV' => 'Magnesium', 'AW' => 'Manganese', 'AX' => 'Nitrate', 'AY' => 'Zinc', 'AZ' => 'Selenium',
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
            optional($row->labSample)->sample_kind,
            optional($row->labSample)->longitude,
            optional($row->labSample)->latitude,
            optional($row->labSample?->site?->customerProperty)->name,
            optional($row->labSample?->site?->customerProperty?->customer)->business_name,
            optional($row->labSample?->site)->name,
            optional($row->labSample?->site?->device)->serial_number,
            optional($row->labSample?->udoseSetting)?->supplement?->name.' '.optional($row->labSample->udoseSetting)->target_dose.'/'.optional($row->labSample->udoseSetting)->trigger_point,
            optional($row->labSample?->site?->customerProperty?->region)->name,
            optional($row->labSample)->sample_id, // TODO: Need to verify this
            optional($row->labSample)->animal_specs,
            optional($row->labSample->sampleTakenBy)->first_name.' '.optional($row->labSample->sampleTakenBy)->last_name,
            optional($row->labSample)->received_datetime->format('d-m-Y'),
            optional($row->analysed_date_time)->format('d-m-Y'),
            optional($row->analysed_date_time)->format('H:i:s'),
            optional($row->labTestParam)->name, // TODO: Need to verify this
            $row->comments,
        ];

        $mappedData = array_merge($mappedData, $this->getPhProbeData($row));
        $mappedData = array_merge($mappedData, $this->getNitrogenData($row));
        $mappedData = array_merge($mappedData, $this->getPhosphorousData($row));

        foreach ($this->resultKeys as $key) {
            $mappedData = array_merge($mappedData, (array) $this->getValue(collect($row->results), $key));
        }

        return $mappedData;
    }

    private function getPhProbeData($data): array
    {
        $subParamResults = $this->collectData($data, 'ph_probe');

        return [
            $this->getValue($subParamResults, 'ph'),
            $this->getValue($subParamResults, 'electrical_conductivity'),
            $this->getValue($subParamResults, 'total_dissolved_solids'),
            $this->getValue($subParamResults, 'salinity'),
            $this->getValue($subParamResults, 'temperature'),
        ];
    }

    private function collectData($data, $key): Collection
    {
        return collect(collect($data->results)->where('key', $key)->first()['sub_params']);
    }

    private function getValue(Collection $parameter, string $key): ?string
    {
        return $parameter->firstWhere('key', $key)['result'] ?? '';
    }

    private function getNitrogenData($data): array
    {
        $subParamResults = $this->collectData($data, 'total_nitrogen');

        return [
            $this->getValue($subParamResults, 'nitrogen_range'),
            $this->getValue($subParamResults, 'nitrogen_dilution'),
            $this->getValue($subParamResults, 'nitrogen'),
            $this->getValue($subParamResults, 'actual_nitrogen'),
            $this->getValue($subParamResults, 'expected_nitrogen'),
            $this->getValue($subParamResults, 'percent_of_expected_nitrogen'),
        ];
    }

    private function getPhosphorousData($data): array
    {
        $subParamResults = $this->collectData($data, 'total_phosphorus');

        return [
            $this->getValue($subParamResults, 'phosphorus_range'),
            $this->getValue($subParamResults, 'phosphorus_dilution'),
            $this->getValue($subParamResults, 'phosphorus'),
            $this->getValue($subParamResults, 'actual_phosphorus'),
            $this->getValue($subParamResults, 'expected_phosphorus'),
            $this->getValue($subParamResults, 'percent_of_expected_phosphorus'),
        ];
    }

    /**
     * @throws Exception
     */
    public function styles(Worksheet $sheet): void
    {
        $this->worksheet = $sheet;

        $sheet->setCellValue('A1', '');
        $sheet->setCellValue('B1', '');
        $sheet->setCellValue('C1', '');
        $sheet->setCellValue('D1', '');

        $sheet->mergeCells('V1:Z1');
        $sheet->setCellValue('V1', 'pH Probe');
        $sheet->getStyle('V1:Z1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F9E79F');

        $sheet->mergeCells('AA1:AF1');
        $sheet->setCellValue('AA1', 'Total Nitrogen');
        $sheet->getStyle('AA1:AF1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EDBB99');

        $sheet->mergeCells('AG1:AL1');
        $sheet->setCellValue('AG1', 'Total Phosphorus');
        $sheet->getStyle('AG1:AL1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('A9DFBF');
        $sheet->mergeCells('AM1:AO1');
        $sheet->setCellValue('AM1', 'Hardness');
        $sheet->getStyle('AM1:AO1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('A9CCE3');

        foreach ($this->cellMerges as $key => $cell) {
            $sheet->mergeCells(sprintf('%s1:%s2', $key, $key));
            $sheet->setCellValue($key.'1', $cell);
        }

        $sheet->getStyle('A1:AZ1')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 12,
        ]);
        // Set the font style for the subheadings
        $sheet->getStyle('U2:AO2')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 12,
        ]);

        $sheet->getStyle('V1:AO1')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 14,
        ]);

        $sheet->getStyle('A1:AZ1')->getAlignment()->applyFromArray([
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ]);
    }
}
