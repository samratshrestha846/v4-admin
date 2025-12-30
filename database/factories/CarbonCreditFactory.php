<?php

namespace Database\Factories;

use App\Constants\AnimalConstants;
use App\Constants\MethaneCalculationConstant;
use App\Constants\VehicleTypes;
use App\Models\CarbonCredit;
use DateInterval;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<CarbonCredit>
 */
class CarbonCreditFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sites = DB::table('sites')->where('installation_type', 'udose')->orderBy('id', 'desc')->take(3)->get()->pluck('id')->toArray();
        // Date with 7 days interval
        $start = now()->subMonths(6);
        $end = now();
        $interval = new DateInterval('P7D');

        $current = $start;
        $dates = [];
        while ($current < $end) {
            $dates[] = $current->format('Y-m-d');
            $current->add($interval);
        }

        $transportEmissionSteps = $this->faker->randomElement([json_encode($this->transportEmissionSteps()), null]);

        return [
            'id' => $this->faker->uuid,
            'site_id' => $this->faker->randomElement($sites),
            'date_calculated' => $this->faker->randomElement($dates),
            'ef_calc' => json_encode($this->efCalc()),
            'baseline_em_calc' => json_encode($this->baselineEmCalc()),
            'transport_emission_steps' => $transportEmissionSteps,
            'electricity_emission' => $this->faker->randomElement([json_encode($this->electricityEmission()), null]),
            'total_emfe' => $this->totalEmfe($transportEmissionSteps),
            'project_emissions' => json_encode($this->projectEmissions()),
            'actual_emission' => $this->actualEmission(),
            'obtained_credit' => $this->obtainedCredit(),
        ];
    }

    public function efCalc()
    {
        $animalType = $this->faker->randomElement(AnimalConstants::ANIMAL_TYPES);
        $ef = AnimalConstants::EMISSION_FACTOR[$animalType] / 365;
        $noOfLivestock = $this->faker->randomNumber(3, false, true);
        $days = MethaneCalculationConstant::NO_OF_DAYS;
        $result = $ef * $noOfLivestock * $days;

        $efCalc = [
            'total_water_flow' => $this->faker->randomNumber(4, false, true),
            'total_nutrient_flow' => $this->faker->randomNumber(4, false, true),
            'period' => $days,
            'animal_type' => $animalType,
            'no_of_livestock_equivalent' => $noOfLivestock,
            'animal_type_emission_factor' => $ef,
            'formula' => MethaneCalculationConstant::ENTERIC_METHANE_EMISSION_FACTOR,
            'result' => $result,
        ];

        return $efCalc;
    }

    public function baselineEmCalc()
    {
        $efCalcResult = $this->efCalc()['result'];
        $gwpFactor = MethaneCalculationConstant::GWP_FACTOR;
        $result = $efCalcResult * $gwpFactor / 1000;

        $baselineEmCalc = [
            'gwp_factor' => $gwpFactor,
            'formula' => MethaneCalculationConstant::BASELINE_EMISSIONS,
            'result' => $result,
        ];

        return $baselineEmCalc;
    }

    public function transportEmissionSteps()
    {
        $vehicleTypes = VehicleTypes::VEHICLETYPES;
        $randomNumber = $this->faker->numberBetween(1, 9);
        $transportEmissionSteps = [];
        for ($x = 0; $x < $randomNumber; $x++) {
            $transportEmissionSteps[] = [
                'from_point' => $this->faker->city,
                'to_point' => $this->faker->city,
                'date' => $this->faker->dateTimeBetween('-3 month', 'now'),
                'vehicle_type' => $this->faker->randomElement($vehicleTypes),
                'no_of_kms' => $this->faker->randomNumber(4, false, true),
                'per_unit_emission' => $this->faker->randomFloat(4, 0, 1),
            ];
        }

        return $transportEmissionSteps;
    }

    public function electricityEmission()
    {
        $electricityEmission = [
            'mixed_at_location' => $this->faker->city,
            'equipment_used' => 'Machine',
            'electricity_consumed' => $this->faker->randomNumber(4),
            'emission_per_unit' => $this->faker->randomFloat(4, 0, 1),
        ];

        return $electricityEmission;
    }

    public function projectEmissions()
    {
        $supplementERF = MethaneCalculationConstant::SUPPLEMENT_ERF;
        $gwpFactor = MethaneCalculationConstant::GWP_FACTOR;
        // EF Calculation
        $efCalcResult = $this->efCalc()['result'];
        $efme = $this->faker->randomNumber(1, false, true) + $this->faker->randomFloat(4, 0.1, 0.9);

        $result = $efCalcResult * (1 - $supplementERF) * ($gwpFactor / 1000) + $efme;
        $projectEmissions = [
            'supplement_erf' => $supplementERF,
            'formula' => MethaneCalculationConstant::PROJECT_EMISSION,
            'result' => $result,
        ];

        return $projectEmissions;
    }

    public function eftCalc()
    {
        $transportEmissionSteps = $this->transportEmissionSteps();
        $eft = 0;
        foreach ($transportEmissionSteps as $step) {
            $nutrientFlow = $this->efCalc()['total_nutrient_flow'];
            $agolinAmount = $nutrientFlow * 0.6 * 0.01; // Assumption
            $eft += $step['per_unit_emission'] * $agolinAmount;
        }

        return $eft;
    }

    public function efeCalc()
    {
        $electricityEmission = $this->electricityEmission();
        $nutrientFlow = $this->efCalc()['total_nutrient_flow'];
        $agolinAmount = $nutrientFlow * 0.6 * 0.01;
        $efe = $electricityEmission['emission_per_unit'] * $agolinAmount;

        return $efe;
    }

    public function totalEmfe($transportEmissionSteps)
    {
        $efe = $this->efeCalc();
        $eft = 0;
        if (! is_null($transportEmissionSteps)) {
            $eft = $this->eftCalc();
        }
        $totalEmfe = $efe + $eft;

        return $totalEmfe;
    }

    public function actualEmission()
    {
        $baseLineResult = $this->baselineEmCalc()['result'];
        $projectEmissionsResult = $this->projectEmissions()['result'];

        $actualEmission = $baseLineResult - $projectEmissionsResult;

        return $actualEmission;
    }

    public function obtainedCredit()
    {
        return (1 / 365) * 7 * $this->actualEmission();
    }
}
