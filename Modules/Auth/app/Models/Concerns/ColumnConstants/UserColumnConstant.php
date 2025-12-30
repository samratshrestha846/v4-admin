<?php

namespace Modules\Auth\Models\Concerns\ColumnConstants;

interface UserColumnConstant
{
    public const ID = 'id';

    public const FIRST_NAME = 'first_name';

    public const LAST_NAME = 'last_name';

    public const EMAIL = 'email';

    public const PASSWORD = 'password';

    public const STATUS = 'status';

    public const CUSTOMER_ID = 'customer_id';

    public const PHONE_NUMBER = 'phone_number';

    public const PROFILE_PICTURE = 'profile_picture';

    public const REMEMBER_TOKEN = 'remember_token';

    public const LAST_ACTIVE = 'last_active';

    public const FCM_TOPIC = 'fcm_topic';

    public const PLATFORMS = 'platforms';
}
