<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddlewareIsProd
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(env('APP_ENV') == 'local'){
            return $next($request);
        }

        if ($request->hasHeader('x-api-key')) {
            if ($request->header('x-api-key') == env('VITE_API_KEY', 'p9k28qz3-t9z9-35l1-0543-o147a79431p115221')) {
                return $next($request);
            }
        }
        return response()->json(trans('all.message.invalid_api_key'), 400);
    }
}
