<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequestSource
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('Request from: ' . $request->method() . ' ' . $request->fullUrl());
        Log::info('Headers: ' .  json_encode($request->headers->all()));

        return $next($request);
    }
}
