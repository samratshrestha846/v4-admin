<?php

namespace Modules\Site\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UdoseListExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(protected Collection $udoseList) {}

    public function map($row): array
    {
        return [
            $row->name,
            optional($row->device)->serial_number,
            optional($row->latestSetting)->supplement_name,
            optional($row->latestUdoseRecordFourHour)->nutrient_tank_level,
            optional($row->latestSetting)->nutrient_tank_capacity,
            optional($row->latestSetting)->target_dose.'mL  / '.optional($row->latestSetting)->trigger_point.'L',
            $row->is_running ? 'Running' : ($row->is_alarmed ? 'Alarmed' : 'Stopped'),
            $row->avg_nutrient_flow ?: '',
            ($row->communicated_at && $row->communicated_at->diffInDays(now()) > 0) ? $row->communicated_at->diffInDays(now()).' Days ago' : '',
            $row->trailer_no,
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Device',
            'Supplement',
            'Nutrient Level (in Litres)',
            'Nutrient Tank Capacity (in Litres)',
            'Dose / Trigger',
            'Doser Status',
            'Tank Run Out (in Days)',
            'Last Communicated at (in Days)',
            'Trailer No',
        ];
    }

    public function collection(): Collection|\Illuminate\Support\Collection
    {
        return $this->udoseList;
    }
}
