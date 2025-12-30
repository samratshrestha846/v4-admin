<?php

namespace App\Constants;

/**
 * @AnimalConstants
 */
class AnimalConstants
{
    public const CATTLE = 'Cattle';

    public const SHEEP_HP = 'Sheep-HP';

    public const SHEEP_LP = 'Sheep-LP';

    public const SHEEP = 'Sheep';

    public const GOAT = 'Goat';

    public const STEER = 'steer';

    public const WEANER = 'weaner';

    public const RAM = 'ram';

    public const BULL = 'bull';

    public const COW = 'cow';

    public const EWE = 'ewe';

    public const NANNY = 'nanny';

    public const ANIMAL_TYPE_OPTIONS = [
        self::CATTLE,
        self::SHEEP,
        self::GOAT,
    ];

    public const ANIMAL_TYPES = [
        self::CATTLE,
        self::SHEEP_HP,
        self::SHEEP_LP,
    ];

    public const EMISSION_FACTOR = [
        self::CATTLE => 63,
        self::SHEEP_HP => 9,
        self::SHEEP_LP => 5,
    ];

    public const ANIMAL_CATEGORIES_OPTIONS = [
        self::STEER,
        self::WEANER,
        self::RAM,
        self::BULL,
        self::COW,
        self::EWE,
        self::NANNY,
    ];
}
