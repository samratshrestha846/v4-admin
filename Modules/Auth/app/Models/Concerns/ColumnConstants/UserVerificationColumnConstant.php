<?php

namespace Modules\Auth\Models\Concerns\ColumnConstants;

interface UserVerificationColumnConstant
{
    public const USER_ID = 'user_id';

    public const CODE = 'code';

    public const TOKEN = 'token';

    public const EXPIRES_AT = 'expires_at';
}
