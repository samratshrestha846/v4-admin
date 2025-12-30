<?php

declare(strict_types=1);

namespace Modules\Auth\Services\LoginPlatform;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\UnauthorizedException;
use Exception;
use Illuminate\Http\JsonResponse;
use Modules\Auth\Models\LoginPlatform;
use Psr\Http\Message\ServerRequestInterface;

class WebBrowser implements LoginPlatformInterface
{
    use ResponseHelper;

    public function __construct(protected LoginPlatform $loginPlatform) {}

    public function getLoginPlatform(): LoginPlatform
    {
        return $this->loginPlatform;
    }

    public function getRefreshToken(ServerRequestInterface $request): mixed
    {
        try {
            if (isset($request->getParsedBody()['refresh_token'])) {
                return $request->getParsedBody()['refresh_token'];
            }

            return $request->getCookieParams()['refreshToken'];
        } catch (Exception $e) {
            throw new UnauthorizedException(__('auth.invalid_refresh_token'));
        }
    }

    public function sendResponse(array $data, string $accessToken, string $refreshToken): JsonResponse
    {
        return $this->responseOk($data + ['token' => $accessToken, 'refresh_token' => $refreshToken]);
    }
}
