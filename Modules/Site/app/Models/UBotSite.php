<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Models\Relations\UBotSiteRelations;

class UBotSite extends Site
{
    use UBotSiteRelations;

    protected $attributes = [self::INSTALLATION_TYPE => Constants::CONFIGURATION_UBOT];
}
