<?php

namespace App\Http\Middleware;

use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Http\Request;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\User;
use Symfony\Component\HttpFoundation\Response;

class PlatformGuard
{
    /**
     * Handle an incoming request.
     *
     * This middleware checks if the authenticated user is allowed access based on their platforms.
     *
     * The flow is as follows:
     * 1. Retrieve the authenticated user from the request.
     * 2. If there is no user, allow the request to proceed (as there's no platform restriction).
     * 3. Define an array of allowed platforms.
     * 4. Determine if the user has any platform that matches the allowed platforms.
     *    - If a match is found, allow the request.
     * 5. If none of the user's platforms match the allowed ones, throw an UnauthorizedException with a 403 status.
     *
     * @param  \Illuminate\Http\Request  $request  The incoming HTTP request.
     * @param  Closure  $next  The next middleware in the pipeline.
     * @return \Symfony\Component\HttpFoundation\Response The response after processing the middleware.
     *
     * @throws \App\Exceptions\UnauthorizedException If the user does not have any allowed platforms.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User $user */
        $user = $request->user();

        // If there is no authenticated user, allow the request to continue.
        if (! $user) {
            return $next($request);
        }

        // Define the allowed platforms.
        $allowedPlatforms = [
            Platform::UHUB->value,
            Platform::DIT_CONNECT->value,
            Platform::NEVILLE->value,
        ];

        // Determine if the user has any allowed platforms.
        $matchedPlatforms = array_intersect($user->platforms, $allowedPlatforms);
        if (! empty($matchedPlatforms)) {
            return $next($request);
        }

        // If no allowed platform is found, deny the request.
        throw new UnauthorizedException('Permission denied.', Response::HTTP_FORBIDDEN);
    }
}
