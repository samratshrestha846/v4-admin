<?php

namespace Modules\Setting\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AgriwebbLivestockReportExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected array $defaultHeaders = [
        'Property',
        'Farm Id',
        'Name',
        'Age Class',
        'Breed',
        'Tag Color',
        'Management Tag',
        'Head',
        'Load AE',
        'Weight Head (kg)',
        'Load AE Per Head',
        'Reported Paddock Id',
        'Reported Paddock Name',
        'Date',
    ];

    public function __construct(protected Builder $builder) {}

    public function query(): Builder
    {
        return $this->builder;
    }

    public function headings(): array
    {
        return $this->defaultHeaders;
    }

    public function map($row): array
    {
        return [
            $row->customerProperty->name ?? '-',
            $row->farm_id,
            $row->name,
            $row->age_class,
            $row->breed,
            $row->tag_colour,
            $row->management_tag,
            $row->head,
            $row->load_ae,
            $row->weight_kg_head,
            $row->load_ae_per_head,
            $row->reported_paddock_id,
            $row->reported_paddock_name,
            $row->created_at,
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $sheet->getStyle('A1:N1')->getFont()->setBold(true);
    }
}
