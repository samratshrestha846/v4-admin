<?php

namespace App\Models\Concerns\ColumnConstants;

interface EmailLogColumnConstant
{
    public const RECIPIENT = 'recipient';

    public const SUBJECT = 'subject';

    public const IS_SENT = 'is_sent';

    public const STATUS = 'status';

    public const ERROR_MESSAGE = 'error_message';

    public const SENT_AT = 'sent_at';

    public const SENDER_SNAPSHOT = 'sender_snapshot';

    public const RECIPIENT_ID = 'recipient_id';

    public const RECIPIENT_TYPE = 'recipient_type';

    public const TYPE = 'type';

    public const ATTEMPT = 'attempt';
}
