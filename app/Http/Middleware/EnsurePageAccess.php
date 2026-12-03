<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePageAccess
{
    public function handle(Request $request, Closure $next, string $mode): Response
    {
        $authenticated = $request->user() !== null;

        if ($mode === 'auth' && ! $authenticated) {
            abort(403);
        }

        if ($mode === 'guest' && $authenticated) {
            abort(403);
        }

        return $next($request);
    }
}
