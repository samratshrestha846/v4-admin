<?php

declare(strict_types=1);

namespace Modules\Device\Exports;

use Carbon\Carbon;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Modules\Site\Repositories\Site\SiteLocation\SiteLocationRepositoryInterface;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeviceSwapOverExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    private int $count = 2;

    private Worksheet $worksheet;

    public function __construct(
        private readonly Builder $builder
    ) {}

    public function map($row): array
    {
        return $row;
    }

    public function headings(): array
    {
        return [
            ['Site Info', 'Removed', 'Installed'],
            [
                'Site Name',
                'Device Serial',
                'Manufactured Date',
                'Modem',
                'Telemetry',
                'Installation Date',
                'Latitude',
                'Longitude',
                'Device Serial',
                'Manufactured Date',
                'Modem',
                'Telemetry',
                'Installation Date',
                'Latitude',
                'Longitude',
            ],
        ];
    }

    /**
     * @throws Exception
     */
    public function styles(Worksheet $sheet): void
    {
        $this->worksheet = $sheet;
        $sheet->mergeCells('B1:H1');
        $sheet->mergeCells('I1:O1');
        $sheet->setCellValue('A1', 'Site Info');
        $sheet->setCellValue('B1', 'Removed Device');
        $sheet->setCellValue('I1', 'Installed Device');
        $this->setRowFillStyle($sheet, 1);

        $sheet->getStyle('A2:O2')->getFill()->applyFromArray(
            [

                'fillType' => 'solid',
                'rotation' => 0,
                'color' => ['rgb' => 'D9D9D9'],

            ]
        );

        $sheet->getStyle('A2:O2')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 14,
        ]);
        $sheet->getStyle('B1:O1')->getFont()->applyFromArray([
            'bold' => true,
            'size' => 14,
            'color' => ['rgb' => '9C0006'],
        ]);
        $sheet->getStyle('B1:H1')->getFont()->applyFromArray([
            'color' => ['rgb' => '9C0006'],
        ]);

        $sheet->getStyle('I1:O1')->getFont()->applyFromArray([
            'color' => ['rgb' => '006100'],
        ]);

        $sheet->getStyle('B1:O1')->getAlignment()->applyFromArray([
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ]);
        for ($rowNum = 3; $rowNum <= $this->count; $rowNum++) {
            $this->setRowFillStyle($sheet, $rowNum);
            $this->setBorderStyle($sheet, $rowNum);
            $sheet->getStyle(sprintf('A%d', $rowNum))->getFont()->applyFromArray(['bold' => true]);
        }
    }

    private function setRowFillStyle(Worksheet $sheet, $rowNum): void
    {
        $sheet->getStyle(sprintf('B%d:H%d', $rowNum, $rowNum))->getFill()->applyFromArray(
            [
                'fillType' => 'solid',
                'rotation' => 0,
                'color' => ['rgb' => 'FFC7CE'],
            ]
        );

        $sheet->getStyle(sprintf('I%d:O%d', $rowNum, $rowNum))->getFill()->applyFromArray([
            'fillType' => 'solid',
            'rotation' => 0,
            'color' => ['rgb' => 'C6EFCE'],
        ]);
    }

    /**
     * @throws Exception
     */
    private function setBorderStyle(Worksheet $sheet, $rowNum): void
    {
        $sheet->getStyle(sprintf('B%d:H%d', $rowNum, $rowNum))->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => '9C0006',
                    ],
                ],
                'top' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => '9C0006',
                    ],
                ],
            ],
        ]);

        $sheet->getStyle(sprintf('I%d:O%d', $rowNum, $rowNum))->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => '006100',
                    ],
                ],
                'top' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => '006100',
                    ],
                ],
            ],
        ]);
    }

    /**
     * @throws BindingResolutionException
     */
    public function prepareRows($removedSiteLocations): array
    {
        /** @var SiteLocationRepositoryInterface $swappedDeviceRepository */
        $swappedDeviceRepository = app()->make(SiteLocationRepositoryInterface::class);
        $swappedSiteLocations = $swappedDeviceRepository->getSiteLocationsByIds(
            $removedSiteLocations->pluck('swapped_site_location_id')->toArray()
        )->with(['site', 'device'])->get();
        $data = [];

        foreach ($removedSiteLocations as $removedSiteLocation) {
            $this->count += 1;
            $swappedSiteLocation = $swappedSiteLocations->where(
                'id',
                $removedSiteLocation->swapped_site_location_id
            )->first();
            $data[] = [
                $removedSiteLocation->site?->name,
                $removedSiteLocation->device?->serial_number,
                $removedSiteLocation->device?->created_at ? Carbon::parse(
                    $removedSiteLocation->device?->created_at
                )->format(
                    'd/m/Y'
                ) : null,
                $removedSiteLocation->device?->gateway_modem_number,
                $removedSiteLocation->device?->telemetry,
                Carbon::parse($removedSiteLocation->created_at)->format('d/m/Y'),
                $removedSiteLocation->site->latitude,
                $removedSiteLocation->site->longitude,

                $swappedSiteLocation?->device?->serial_number,
                $swappedSiteLocation?->device?->created_at ? Carbon::parse(
                    $swappedSiteLocation?->device?->created_at
                )->format(
                    'd/m/Y'
                ) : null,
                $swappedSiteLocation?->device?->gateway_modem_number,
                $swappedSiteLocation?->device?->telemetry,
                Carbon::parse($swappedSiteLocation?->created_at)->format('d/m/Y'),
                $swappedSiteLocation?->site->latitude,
                $swappedSiteLocation?->site->longitude,
            ];
        }

        return $data;
    }

    public function query(): Builder
    {
        return $this->builder;
    }
}
