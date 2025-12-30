<?php

declare(strict_types=1);

namespace Modules\Customer\Models\Concerns\ColumnConstants;

interface CreditAccountColumnConstant
{
    public const ID = 'id';

    public const CUSTOMER_ID = 'customer_id';

    public const TOKEN = 'token';

    public const TOKEN_EXPIRES_AT = 'token_expires_at';

    public const SHORT_URL = 'short_url';

    public const STATUS = 'status';

    public const AUTHORIZED_REPRESENTATIVE_NAME = 'authorized_representative_name';

    public const SIGNATURE_FILE_PATH = 'signature_file_path';

    public const LEGAL_ENTITY_NAME = 'legal_entity_name';

    public const TRADING_NAME = 'trading_name';

    public const ABN = 'abn';

    public const ACN = 'acn';

    public const BUSINESS_STRUCTURE = 'business_structure';

    public const YEAR_OF_INCEPTION = 'year_of_inception';

    public const BUSINESS_ADDRESS = 'business_address';

    public const BILLING_ADDRESS = 'billing_address';

    public const DATE_OF_SUBMISSION = 'date_of_submission';

    public const APPROVED_BY_ID = 'approved_by_id';

    public const APPROVED_AT = 'approved_at';

    public const IS_THIS_A_TRUST = 'is_this_a_trust';
}
