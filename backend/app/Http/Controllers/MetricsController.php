<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CountRequests;
use Illuminate\Http\Response;

class MetricsController extends Controller
{
    public function __invoke(): Response
    {
        return response(
            "# HELP app_http_requests_total Total HTTP requests handled by the application.\n"
            ."# TYPE app_http_requests_total counter\n"
            ."app_http_requests_total ".CountRequests::requests()."\n",
            200,
            ['Content-Type' => 'text/plain; version=0.0.4']
        );
    }
}
