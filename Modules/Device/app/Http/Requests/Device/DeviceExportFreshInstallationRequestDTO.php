<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

class DeviceExportFreshInstallationRequestDTO
{
    public function __construct(
        public string $asOfDateFrom,
        public string $asOfDateTo
    ) {}
}
