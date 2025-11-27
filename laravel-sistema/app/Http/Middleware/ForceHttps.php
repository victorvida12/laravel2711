<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Forçar uso do APP_URL sem porta
        if (env('APP_URL') && str_contains(env('APP_URL'), 'https')) {
            $request->server->set('HTTPS', 'on');
        }
        
        return $next($request);
    }
}