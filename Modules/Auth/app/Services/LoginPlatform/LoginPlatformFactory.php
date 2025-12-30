<?php

declare(strict_types=1);

namespace Modules\Auth\Services\LoginPlatform;

use InvalidArgumentException;
use Modules\Auth\Models\LoginPlatform;
use Psr\Http\Message\ServerRequestInterface;

class LoginPlatformFactory
{
    public static function make(ServerRequestInterface $request): LoginPlatformInterface
    {
        $platform = self::resolvePlatform($request);

        $ipAddress = $request->getServerParams()['REMOTE_ADDR'] ?? '0.0.0.0';

        $userAgent = $platform === 'web' ? self::resolveUserAgent($request) : null;

        $loginPlatform = new LoginPlatform([
            'platform' => $platform,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        return self::createPlatformInstance($platform, $loginPlatform);
    }

    private static function resolvePlatform(ServerRequestInterface $request): string
    {
        $platform = $request->getHeader('Platform')[0] ?? 'web';
        $validPlatforms = ['ios', 'android', 'web'];

        return in_array($platform, $validPlatforms, true) ? $platform : 'web';
    }

    private static function resolveUserAgent(ServerRequestInterface $request): ?string
    {
        return json_encode($request->getHeader('User-Agent'));
    }

    private static function createPlatformInstance(
        string $platform,
        LoginPlatform $loginPlatform
    ): LoginPlatformInterface {
        return match ($platform) {
            'ios', 'android' => new Mobile($loginPlatform),
            'web' => new WebBrowser($loginPlatform),
            default => throw new InvalidArgumentException('Unsupported platform: '.$platform),
        };
    }
}
