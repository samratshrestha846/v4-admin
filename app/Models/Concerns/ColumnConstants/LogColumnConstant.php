<?php

namespace App\Models\Concerns\ColumnConstants;

interface LogColumnConstant
{
    public const MODEL_TYPE = 'model_type';

    public const MODEL_ID = 'model_id';

    public const OLD_VALUE = 'old_value';

    public const NEW_VALUE = 'new_value';

    public const DESCRIPTION = 'description';

    public const TYPE = 'type';

    public const USER_ID = 'user_id';

    public const TYPE_SATELLITE_COMMUNICATION = 'satellite_communication';

    public const TYPE_CREATE = 'create';

    public const TYPE_UPDATE = 'update';

    public const TYPE_DELETE = 'delete';

    public const TYPE_NOTE = 'note';
}
