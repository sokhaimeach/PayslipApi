<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('MY-API-KEY');
        $pwdKey = $request->header('MY-PWD-KEY');

        if (!$apiKey || !hash_equals(
            (string) config('app.api_access_key'),
            $apiKey
        )) {
            return ApiResponse::error(401, 'Unauthorized access');
        }

        // check pwd
        if (!$pwdKey || !hash_equals(
            (string) config('app.pwd_key'),
            $pwdKey
        )) {
            return ApiResponse::error(401, 'Unauthorized access');
        }

        return $next($request);
    }
}
