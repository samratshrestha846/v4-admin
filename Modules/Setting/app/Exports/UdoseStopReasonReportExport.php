<?php

declare(strict_types=1);

namespace Modules\Setting\Exports;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Modules\Setting\Models\UdoseStopReason;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * @template-implements WithMapping<UdoseStopReason>
 */
class UdoseStopReasonReportExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected array $defaultHeadings = [
        'Name',
        'Customer',
        'Property',
        'Reason',
        'Description',
        'Status',
        'Date',
    ];

    public function __construct(protected Builder $builder) {}

    public function query(): Builder
    {
        return $this->builder;
    }

    public function headings(): array
    {
        return $this->defaultHeadings;
    }

    public function map($row): array
    {
        return [
            $row->site->name ?? '-',
            $row->site->customerProperty->customer->business_name ?? '-',
            $row->site->customerProperty->name ?? '-',
            $row->reason ?? '-',
            $row->notes ?? '-',
            $row->status->name,
            $row->acknowledge_at ? Carbon::parse($row->acknowledge_at)->setTimezone('Australia/Brisbane')->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
    }
}
