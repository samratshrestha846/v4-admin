<?php

namespace App\Http\Controllers\Auth;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Psr\Http\Message\ServerRequestInterface;

/**
 * @ClientLoginController
 */
class ClientLoginController extends Controller
{
    use ResponseHelper;

    public function token(ServerRequestInterface $request): JsonResponse
    {
        $response = (App::make(AccessTokenController::class))->issueToken($request);
        $response = json_decode($response->getContent());

        return $this->responseOk($response);
    }
}
