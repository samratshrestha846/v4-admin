<?php

declare(strict_types=1);

namespace Modules\Device\Exports;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * @UdoseReportExport
 */
class DeviceExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    protected array $defaultHeadings = [
        'Device Serial',
        'Manufactured Date',
        'Modem',
        'Is Refurbished',
        'Telemetry',
        'Stock Status',
        'Stock Updated On',
        'Site Name',
        'Cage Serial_Number',
        'Latitude',
        'Longitude',
        'Location Updated At',
        'Nutrient Tank Capacity',
    ];

    public function __construct(
        protected Builder $builder
    ) {}

    public function headings(): array
    {
        return $this->defaultHeadings;
    }

    public function query(): Builder
    {
        return $this->builder;
    }

    public function map($row): array
    {
        $stockTypeHistory = count($row->stockTypeHistory) ? $row->stockTypeHistory[0] : null;
        $tagNames = $row->tags->pluck('name')->toArray();

        return [
            $row->serial_number,
            $row->created_at ? Carbon::parse($row->created_at)->format(
                'd/m/Y'
            ) : null,
            $row->gateway_modem_number,
            in_array('Refurbished', $tagNames, true) ? 'Yes' : 'No',
            $row->telemetry,
            $stockTypeHistory?->stock_type_name,
            (bool) $stockTypeHistory ?
                Carbon::parse($stockTypeHistory->created_at)->format('d/m/Y') :
                null,
            $row->site?->name,
            $row->site?->cage_serial_number,
            $row->latitude,
            $row->longitude,
            $row->location_updated_at,
            $row->site?->latestSetting?->nutrient_tank_capacity ?: 'N/A',
        ];
    }
}
