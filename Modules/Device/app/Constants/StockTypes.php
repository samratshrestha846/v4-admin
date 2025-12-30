<?php

declare(strict_types=1);

namespace Modules\Device\Constants;

/**
 * @StockTypes
 */
class StockTypes
{
    public const PROVISIONED = 'Provisioned';

    public const PRODUCTION = 'Production';

    public const TESTING = 'Testing';

    public const READY = 'Ready';

    public const FACTORY_OUTGOING = 'Factory Outgoing';

    public const INSTALLED = 'Installed';

    public const INSTALLATION_AWAITING = 'Installation Awaiting';

    public const FACTORY_INCOMING = 'Factory Incoming';

    public const REPAIR = 'Repair';

    public const RETIRED = 'Retired';

    public const MAP_STOCK_TYPE_CODE = [
        self::PROVISIONED => 1,
        self::PRODUCTION => 2,
        self::TESTING => 3,
        self::READY => 4,
        self::FACTORY_OUTGOING => 5,
        self::INSTALLED => 6,
        self::FACTORY_INCOMING => 7,
        self::REPAIR => 8,
        self::RETIRED => 9,
        self::INSTALLATION_AWAITING => 10,
    ];

    public const FROM_STOCK_TYPE_TO = [
        self::PROVISIONED => [self::PRODUCTION],
        self::PRODUCTION => [self::TESTING],
        self::TESTING => [self::PRODUCTION, self::READY],
        self::READY => [self::FACTORY_OUTGOING],
        self::FACTORY_OUTGOING => [self::INSTALLED],
        self::INSTALLED => [self::FACTORY_INCOMING],
        self::FACTORY_INCOMING => [self::REPAIR],
        self::REPAIR => [self::TESTING],
        self::INSTALLATION_AWAITING => [self::INSTALLATION_AWAITING],
    ];

    public const STOCK_TYPES_TO_CREATE_SITE = [
        self::READY,
        self::FACTORY_OUTGOING,
        self::INSTALLATION_AWAITING,
    ];

    public const STOCK_TYPE_ACTIVE = 1;

    public const STOCK_TYPE_INACTIVE = 0;

    public const STOCK_TYPES_TO_CREATE_TEST_SITE = [
        self::TESTING,
        self::READY,
    ];
}
