<?php

namespace Modules\CarbonCredit\Exports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CarbonCreditExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    protected array $headings = [
        'Calculated Date',
        'Supplement Name',
        'Customer Name',
        'Customer Property Name',
        'Site Name',
        'Transport Emission',
        'Electricity Emission',
        'Baseline Emission',
        'Total Carbon Emission Reduction',
        'Livestock Type',
        'Total Water Flow',
        'Total Nutrition Flow',
    ];

    public function __construct(protected Builder $carbonCreditQuery) {}

    public function query(): Relation|Builder|QueryBuilder
    {
        return $this->carbonCreditQuery;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function map($row): array
    {
        return [
            $row->date_calculated,
            $row->supplement?->name,
            $row->site->customerProperty->customer->name,
            $row->site->customerProperty->name,
            $row->site->name,
            $row->transport_emission,
            $row->electricity_emission,
            $row->baseline_emission,
            $row->actual_emission,
            $row->efc_calc?->animal_type,
            $row->efc_calc?->total_water_flow,
            $row->efc_calc?->total_nutrient_flow,
        ];
    }
}
