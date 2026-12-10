<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BkashAgentMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isBkashAgent()) {
            abort(403, 'Unauthorized. bKash agent access only.');
        }

        return $next($request);
    }
}
