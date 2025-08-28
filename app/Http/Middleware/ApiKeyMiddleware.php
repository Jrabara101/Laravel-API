<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('X-API-Key');

        if ($key !== env('API_KEY')) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }

        return $next($request);
    }
}
