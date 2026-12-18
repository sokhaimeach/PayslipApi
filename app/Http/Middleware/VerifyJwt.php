<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyJwt
{
    public function __construct(private readonly JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization', '');
        if (! preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            return response()->json(['message' => 'Missing or invalid token'], 401);
        }

        $claims = $this->jwt->verify(trim($matches[1]));
        if ($claims === null) {
            return response()->json(['message' => 'Token expired or invalid'], 401);
        }

        $request->attributes->set('jwt_claims', $claims);

        return $next($request);
    }
}