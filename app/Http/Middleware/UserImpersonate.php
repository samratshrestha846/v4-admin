<?php

namespace App\Http\Middleware;

use App\Exceptions\CustomException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Models\User;
use Symfony\Component\HttpFoundation\Response;

class UserImpersonate
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     *
     * @throws CustomException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->header('X-User-ID');

        if (! $userId) {
            throw new CustomException('X-User-ID header is missing');
        }

        if (Auth::guest()) {
            $user = User::query()->find($userId);
            if (! $user) {
                throw new CustomException('User not found');
            }
            Auth::login($user);
        }

        return $next($request);
    }
}
