<?php

namespace App\Constants;

/**
 * @VehicleType
 */
class VehicleTypes
{
    public const VANS = 'Vans';

    public const HGV = 'HGV';

    public const HGV_REFRIGRATED = 'HGV refrigrated';

    public const FREIGHT_FLIGHTS = 'Freight Flights';

    public const RAIL = 'Rail';

    public const SEA_TANKER = 'Sea Tanker';

    public const CARGO_SHIP = 'Cargo Ship';

    public const VEHICLETYPES = [
        self::VANS,
        self::HGV,
        self::HGV_REFRIGRATED,
        self::FREIGHT_FLIGHTS,
        self::RAIL,
        self::SEA_TANKER,
        self::CARGO_SHIP,
    ];
}
