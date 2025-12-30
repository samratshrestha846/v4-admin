<?php

namespace App\Http\Resources\CarbonCredit;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @CarbonCreditDetailResource
 */
class CarbonCreditDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'total' => $this['total'],
            'last_six_months' => $this['last_six_months'],
            'last_three_months' => $this['last_three_months'],
            'last_month' => $this['last_month'],
            'last_seven_days' => $this['last_seven_days'],
            'baseline_emission_in_last_seven_days' => $this['baseline_emission_in_last_seven_days'],
            'project_emission_in_last_seven_days' => $this['project_emission_in_last_seven_days'],
        ];
    }
}
