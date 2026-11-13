<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CountRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('metrics')) {
            return $next($request);
        }

        Cache::add('metrics:http_requests_total', 0);
        Cache::increment('metrics:http_requests_total');

        return $next($request);
    }

    public static function requests(): int
    {
        return (int) Cache::get('metrics:http_requests_total', 0);
    }
}
