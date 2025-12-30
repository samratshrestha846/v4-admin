<?php

namespace Modules\Site\Http\Requests\UDoseSite;

class UdoseSiteDropdownListDTO
{
    public function __construct(
        public ?int $customerPropertyId = null,
        public ?array $status = null,
        public ?bool $isDeviceInstalled = null,
        public ?int $siteId = null
    ) {}
}
