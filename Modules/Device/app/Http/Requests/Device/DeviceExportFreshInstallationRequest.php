<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use Illuminate\Foundation\Http\FormRequest;

class DeviceExportFreshInstallationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'as_of_date_from' => ['required', 'date_format:Y-m-d'],
            'as_of_date_to' => ['required', 'date_format:Y-m-d', 'gte:as_of_date_from'],
        ];
    }
}
