<?php

namespace App\Observers;

use App\Exceptions\CustomException;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use Illuminate\Http\Response;

class SupplementObserver
{
    public function creating(Supplement $supplement): void
    {
        if (is_null($supplement->{SupplementColumnConstant::EXTERNAL_DEVICE_ID})) {
            $supplement->{SupplementColumnConstant::EXTERNAL_DEVICE_ID} = Supplement::max(
                Supplement::EXTERNAL_DEVICE_ID
            ) + 1;
        }
    }

    public function updating(Supplement $supplement)
    {
        if ($supplement->getOriginal('is_active') === false) {
            throw new CustomException(
                'Update not allowed because its already inactive',
                Response::HTTP_FORBIDDEN
            );
        }
        if ($supplement->isDirty(SupplementColumnConstant::NUTRITION)) {
            $dirtyNutrition = $supplement->nutrition;
            $supplement->nutrition = $supplement->getOriginal('nutrition');
            $supplement->is_active = false;

            Supplement::create([
                SupplementColumnConstant::NAME => $supplement->name,
                SupplementColumnConstant::SLUG => $supplement->slug,
                SupplementColumnConstant::EXTERNAL_DEVICE_ID => $supplement->external_device_id,
                SupplementColumnConstant::NUTRITION => $dirtyNutrition,
                SupplementColumnConstant::DENSITY => $supplement->density,
                SupplementColumnConstant::IS_ACTIVE => true,
                SupplementColumnConstant::METHANE_REDUCING_FACTOR => $supplement->methane_reducing_factor,
                SupplementColumnConstant::STANDARD_CONCENTRATION => $supplement->standard_concentration,
            ]);
        }
    }
}
