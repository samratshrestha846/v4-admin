<?php

namespace App\Repositories\CarbonCredit;

use Illuminate\Http\Request;

/**
 * @CarbonCreditInterface
 */
interface CarbonCreditInterface
{
    public function getCarbonCreditDetail(Request $request, $id): array;
}
