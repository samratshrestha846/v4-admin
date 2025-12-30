<?php

namespace App\Http\Middleware;

use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyRole
{
    /**
     * Handle an incoming request.
     *
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $authUser = Auth::user();
        if (is_null($authUser)) {
            return $next($request);
        }
        $roles = explode('|', $role);

        foreach ($roles as $role) {
            $isRole = "is$role";
            if ($authUser->$isRole()) {
                return $next($request);
            }
        }

        throw new UnauthorizedException;
    }
}
