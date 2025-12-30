<?php

namespace App\Http\Middleware;

use App\Models\ApplicationMonitoring;
use Closure;
use Exception;
use Illuminate\Http\Request;

/**
 * @LogApplicationMonitoring
 */
class LogApplicationMonitoring
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $startTimeInMicroseconds = microtime(true);

        $response = $next($request);

        try {
            $agent = $request->header('User-Agent');
            if (strpos($agent, 'ELB-HealthChecker') !== false) {
                return $response;
            }

            $endTimeInMicroseconds = microtime(true);
            $responseTime = round(($endTimeInMicroseconds - $startTimeInMicroseconds) / 1000, 6);
            $applicationMonitoring = new ApplicationMonitoring;
            $applicationMonitoring->user_id = auth()->id();
            $applicationMonitoring->platform = ! empty($request->header('Platform')) ? $request->header('Platform') : 'Web';
            $applicationMonitoring->request_method = $request->method();
            $applicationMonitoring->request_path = $request->path();
            $applicationMonitoring->response_time = $responseTime;
            $applicationMonitoring->ip_address = $request->ip();
            $applicationMonitoring->memory_usage = round(memory_get_usage() / 1000000, 6);
            $applicationMonitoring->save();
        } catch (Exception $exception) {
            // do nothing
        }

        return $response;
    }
}
