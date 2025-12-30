<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportAssetUsageReport implements FromQuery, ShouldAutoSize, WithEvents, WithHeadings, WithMapping
{
    public function __construct(protected Builder $builder) {}

    public function query(): Builder
    {
        return $this->builder;
    }

    public function headings(): array
    {
        return [
            [
                'Site',
                'Customer',
                'Customer Property',
                'Active Days',
                'Nutrient Flow',
                'Adjusted Dose Rate',
                'Monthly Usage',
                'Monthly Usage',
                'Active Days Usage',
                'Active Days Usage',
                'Report Date',
            ],
            [
                '', '', '', '', '', '',
                'Udose Utilisation',
                'Nutrient Consumption Per Head',
                'Udose Utilisation',
                'Nutrient Consumption Per Head',
                '',
            ],
        ];
    }

    public function map($row): array
    {
        return [
            optional($row->site)->name,
            optional($row->site->customerProperty->customer)->business_name,
            optional($row->site->customerProperty)->name,
            $row->active_days,
            $row->nutrient_flow,
            $row->adjusted_dose_rate,
            $row->monthly_record->udose_utilisation,
            $row->monthly_record->nutrient_consumption_per_head,
            $row->active_days_record->udose_utilisation,
            $row->active_days_record->nutrient_consumption_per_head,
            $row->report_date,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $this->applyHeaderStyles($sheet);
                $this->mergeHeaderCells($sheet);
            },
        ];
    }

    private function applyHeaderStyles($sheet): void
    {
        $styleArray = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF0070C0'],
            ],
        ];

        $sheet->getStyle('A1:K1')->applyFromArray($styleArray);
        $sheet->getStyle('G1:H1')->applyFromArray($styleArray);
        $sheet->getStyle('G2:J2')->applyFromArray($styleArray);
    }

    private function mergeHeaderCells($sheet): void
    {
        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:B2');
        $sheet->mergeCells('C1:C2');
        $sheet->mergeCells('D1:D2');
        $sheet->mergeCells('E1:E2');
        $sheet->mergeCells('F1:F2');
        $sheet->mergeCells('K1:K2');
        $sheet->mergeCells('G1:H1');
        $sheet->mergeCells('I1:J1');
    }
}
