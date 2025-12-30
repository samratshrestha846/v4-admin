<?php

namespace App\Http\Controllers\CarbonCredit;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\CarbonCredit\CarbonCreditDetailResource;
use App\Repositories\CarbonCredit\CarbonCreditInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @CarbonCreditController
 */
class CarbonCreditController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CarbonCreditInterface $carbonCreditInterface) {}

    public function carbonCredits(Request $request, $id): JsonResponse
    {
        return $this->responseOk(CarbonCreditDetailResource::make($this->carbonCreditInterface->getCarbonCreditDetail($request, $id)));
    }
}
