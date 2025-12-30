<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * @CeresTagObservationsExport
 */
class CeresTagObservationsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    protected array $defaultHeadings = [
        'Observation Date (UTC)',
        'Latitude',
        'Longitude',
        'Location_Accuracy',
        'Grazing_Minutes',
        'Temperature',
        'Resting/Ruminating_Minutes',
        'Walking_Minutes',
        'Other_Minutes',
    ];

    public function __construct(protected Collection $observations) {}

    public function headings(): array
    {
        return $this->defaultHeadings;
    }

    public function map($row): array
    {
        return [
            $row->observation_date,
            isset($row->data['Latitude']) ? $row->data['Latitude'] : '',
            isset($row->data['Longitude']) ? $row->data['Longitude'] : '',
            isset($row->data['Location_Accuracy']) ? $row->data['Location_Accuracy'] : '',
            isset($row->data['Grazing_Minutes']) ? $row->data['Grazing_Minutes'] : '',
            isset($row->data['Temperature']) ? $row->data['Temperature'] : '',
            isset($row->data['Ruminating_Minutes']) ? $row->data['Ruminating_Minutes'] : '',
            isset($row->data['Walking_Minutes']) ? $row->data['Walking_Minutes'] : '',
            isset($row->data['Other_Minutes']) ? $row->data['Other_Minutes'] : '',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return $this->observations;
    }
}
