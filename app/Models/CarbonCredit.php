<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @CarbonCredit
 *
 * @property int $id
 * @property int $site_id
 * @property CarbonInterface $date_calculated
 * @property object $ef_calc
 * @property object $baseline_em_calc
 * @property array $transport_emission_steps
 * @property object $electricity_emission
 * @property decimal $total_emfe
 * @property object $project_emissions
 * @property decimal $actual_emission
 * @property decimal $obtained_credit
 */
class CarbonCredit extends Model
{
    use HasFactory;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        'site_id',
        'date_calculated',
        'ef_calc',
        'baseline_em_calc',
        'transport_emission_steps',
        'electricity_emission',
        'total_emfe',
        'project_emissions',
        'actual_emission',
        'obtained_credit',
    ];

    protected $casts = [
        'date_calculated' => 'date',
        'transport_emission_steps' => 'array',
    ];
}
