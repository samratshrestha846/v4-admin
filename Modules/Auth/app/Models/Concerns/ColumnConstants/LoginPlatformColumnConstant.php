<?php

declare(strict_types=1);

namespace Modules\Auth\Models\Concerns\ColumnConstants;

interface LoginPlatformColumnConstant
{
    public const ID = 'id';

    public const USER_ID = 'user_id';

    public const PLATFORM = 'platform';

    public const IP_ADDRESS = 'ip_address';

    public const USER_AGENT = 'user_agent';
}
