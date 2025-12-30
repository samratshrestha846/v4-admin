<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

class DeviceExportReportRequest extends DeviceListRequest
{
    public function rules(): array
    {
        return [
            'as_of_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
