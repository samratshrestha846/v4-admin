<?php

declare(strict_types=1);

namespace Modules\Device\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\Device;

class IsDeviceInstalled implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     */
    public function passes($attribute, $value): bool
    {
        $deviceHasSiteAndInstalled = Device::query()
            ->whereHas('site')
            ->whereHas('stockType', function ($query) {
                $query->where(StockTypeColumnConstant::SLUG, StockTypes::INSTALLED);
            })
            ->where(DeviceColumnConstant::ID, request('id'))
            ->first();

        return is_null($deviceHasSiteAndInstalled);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return 'Please detach the device from the site before changing its stock type.';
    }
}
