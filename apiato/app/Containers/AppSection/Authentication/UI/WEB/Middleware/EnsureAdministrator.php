<?php

namespace App\Containers\AppSection\Authentication\UI\WEB\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAdministrator
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Administrator access is required.');

        return $next($request);
    }
}
