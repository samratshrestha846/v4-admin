<?php

namespace Modules\Customer\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountPublicRequest;
use Modules\Customer\Services\RequestServices\CreditAccountRequestService;

class CreditAccountPublicController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CreditAccountRequestService $service) {}

    /**
     * @throws CustomException
     */
    public function store(CreditAccountPublicRequest $request, string $token): JsonResponse
    {
        return $this->responseCreated($this->service->create($request, $token));
    }
}
