<?php

declare(strict_types=1);

namespace App\Exports;

use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FeedAnalysisCalculationReport implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(
        protected float $totalWaterFlow,
        protected float $totalNutrientFlow,
        protected float $concentration,
        protected string $supplementName,
        protected array $breakdownPerGram,
        protected array $breakdownPerMl,
    ) {}

    public function array(): array
    {
        $result = [];

        $result[] = ['Feed Analysis Calculation'];

        $result[] = ['Description', 'Value'];
        $result[] = ['Total Water Flow (L)', $this->totalWaterFlow];
        $result[] = ['Total Nutrient Flow (mL)', $this->totalNutrientFlow];
        $result[] = ['Concentration (g/L)', $this->concentration];
        $result[] = ['Supplement Name', $this->supplementName];
        $result[] = ['Date Range', now()->subDays(6)->format('Y-m-d').' to '.now()->format('Y-m-d')];

        $result[] = ['Nutrient Breakdown (g/g)'];
        $result[] = ['Nutrient', 'Breakdown (g)'];

        foreach ($this->breakdownPerGram as $key => $value) {
            $result[] = [Str::title(str_replace('_', ' ', $key)), $value];
        }

        $result[] = ['Nutrient Breakdown (g/ml)'];
        $result[] = ['Nutrient', 'Breakdown (g)'];
        foreach ($this->breakdownPerMl as $key => $value) {
            $result[] = [Str::title(str_replace('_', ' ', $key)), $value];
        }

        return $result;
    }

    public function title(): string
    {
        return 'Feed Analysis Report';
    }

    /**
     * @throws Exception
     */
    public function styles(Worksheet $sheet): void
    {
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1:B1')->getFont()->setBold(true)->setSize(18);
        $sheet->getStyle('A1:B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:B1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFE0B2');

        $sheet->getStyle('A2:B2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2:B2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFBBDEFB');

        $sheet->mergeCells('A8:B8');
        $sheet->getStyle('A8:B8')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A8:B8')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFC8E6C9');

        $sheet->getStyle('A9:B9')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A9:B9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0F7FA');

        $nextRow = count($this->breakdownPerGram) + 10;
        $sheet->mergeCells("A$nextRow:B$nextRow");
        $sheet->getStyle("A$nextRow:B$nextRow")->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle("A$nextRow:B$nextRow")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFC8E6C9');

        $nextRow++;

        $sheet->getStyle("A{$nextRow}:B$nextRow")->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle("A$nextRow:B$nextRow")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0F7FA');

        $lastRow = count($this->breakdownPerGram) + count($this->breakdownPerMl) + 11;
        $sheet->getStyle("A1:B{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $sheet->getStyle("A1:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getColumnDimension('A')->setWidth(40);
        $sheet->getColumnDimension('B')->setWidth(20);
    }
}
