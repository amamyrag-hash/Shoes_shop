<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AssignRequestId
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       $requestId = $request->header('X-Request-Id') ?? (string) Str::uuid();
       $request->headers->set('X-Request-Id' , $requestId);
       Log::withoutContext(['X-Request-Id', $requestId]);
       $response = $next($request);
       $response->headers->set('X-Request-Id', $requestId);
       return $response;
    }
}
