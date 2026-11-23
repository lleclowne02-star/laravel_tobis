<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleware
{
    /** Le groupe de routes vérifie la connexion, puis ce middleware vérifie le rôle. */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'client', 403);

        return $next($request);
    }
}
