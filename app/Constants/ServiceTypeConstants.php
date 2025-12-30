<?php

namespace App\Constants;

class ServiceTypeConstants
{
    public const FULL_SERVICE_MODEL = 'FSM';

    public const RESEARCH_AND_DEVELOPMENT = 'Research and Development';

    public const PROOF_OF_CONCEPT = 'Proof of Concept';

    public const BUSINESS_CLASSIC = 'Business Classic';

    public const RENTAL = 'Rental';

    public const FULL_SERVICE_MODEL_SLUG = 'fsm';

    public const RESEARCH_AND_DEVELOPMENT_SLUG = 'research_and_development';

    public const PROOF_OF_CONCEPT_SLUG = 'proof_of_concept';

    public const BUSINESS_CLASSIC_SLUG = 'business_classic';

    public const RENTAL_SLUG = 'rental';

    public const CREDIT_TYPE = [
        ['label' => self::FULL_SERVICE_MODEL, 'value' => self::FULL_SERVICE_MODEL_SLUG],
        ['label' => self::RESEARCH_AND_DEVELOPMENT, 'value' => self::RESEARCH_AND_DEVELOPMENT_SLUG],
        ['label' => self::PROOF_OF_CONCEPT, 'value' => self::PROOF_OF_CONCEPT_SLUG],
        ['label' => self::BUSINESS_CLASSIC, 'value' => self::BUSINESS_CLASSIC_SLUG],
        ['label' => self::RENTAL, 'value' => self::RENTAL_SLUG],
    ];
}
