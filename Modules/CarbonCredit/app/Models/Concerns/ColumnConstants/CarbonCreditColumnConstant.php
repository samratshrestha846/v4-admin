<?php

namespace Modules\CarbonCredit\Models\Concerns\ColumnConstants;

interface CarbonCreditColumnConstant
{
    public const ID = 'id';

    public const SITE_ID = 'site_id';

    public const DATE_CALCULATED = 'date_calculated';

    public const EF_CALC = 'ef_calc';

    public const BASELINE_EM_CALC = 'baseline_em_calc';

    public const TRANSPORT_EMISSION_STEPS = 'transport_emission_steps';

    public const ELECTRICITY_EMISSION = 'electricity_emission';

    public const TOTAL_EMFE = 'total_emfe';

    public const PROJECT_EMISSIONS = 'project_emissions';

    public const ACTUAL_EMISSION = 'actual_emission';

    public const OBTAINED_CREDIT = 'obtained_credit';

    public const SITE_SUPPLEMENT_ID = 'site_supplement_id';
}
