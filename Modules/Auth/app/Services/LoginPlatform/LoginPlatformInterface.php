<?php

declare(strict_types=1);

namespace Modules\Auth\Services\LoginPlatform;

use Illuminate\Http\JsonResponse;
use Modules\Auth\Models\LoginPlatform;
use Psr\Http\Message\ServerRequestInterface;

interface LoginPlatformInterface
{
    public function getLoginPlatform(): LoginPlatform;

    public function getRefreshToken(ServerRequestInterface $request): mixed;

    public function sendResponse(array $data, string $accessToken, string $refreshToken): JsonResponse;
}
