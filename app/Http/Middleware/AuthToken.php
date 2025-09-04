<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Traits\ResponseTrait;
use Symfony\Component\HttpFoundation\Response;

class AuthToken
{
    use ResponseTrait;

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken()
            ?? $request->header('X-Auth-Token')
            ?? $request->query('token');

        if (!$token) {
            Log::notice('Missing API token', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            return $this->errorResponse(
                [],
                'Missing token',
                Response::HTTP_UNAUTHORIZED
            );
        }

        if ($token !== config('services.api.token')) {
            Log::warning('Unauthorized API access attempt', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'provided_token' => $token,
            ]);

            return $this->errorResponse(
                [],
                'Unauthorized',
                Response::HTTP_UNAUTHORIZED
            );
        }

        return $next($request);
    }
}
