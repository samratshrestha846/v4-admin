<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogLatestActiveTimeOfUser
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $authUser = Auth::user();
        if ($authUser) {
            $authUser->last_active = Carbon::now()->toDateTimeString();
            $authUser->save();
        }

        return $response;
    }
}
