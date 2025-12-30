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
class DeviceFreshInstallationExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    protected array $defaultHeadings = [
        'Device Serial',
        'Manufactured Date',
        'Modem',
        'Telemetry',
        'Installation Date',
        'Site Name',
        'Latitude',
        'Longitude',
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
        return [
            $row->device?->serial_number,
            $row->device?->created_at ? Carbon::parse($row->device?->created_at)->format(
                'd/m/Y'
            ) : null,
            $row->device?->gateway_modem_number,
            $row->device?->telemetry,
            Carbon::parse($row->created_at)->format('d/m/Y'),
            $row->name,
            $row->latitude,
            $row->longitude,
        ];
    }
}
