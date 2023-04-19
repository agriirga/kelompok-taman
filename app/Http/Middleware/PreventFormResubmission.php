<?php

namespace App\Http\Middleware;

use Closure;

class PreventFormResubmission
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($request->isMethod('post')) {
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->header('Pragma', 'no-cache');
            $response->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}