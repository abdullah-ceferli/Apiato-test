<?php

namespace App\Containers\AppSection\Authentication\UI\WEB\Middleware;

use App\Containers\AppSection\Authentication\Tasks\CheckSessionTokenTask;
use App\Containers\AppSection\Authentication\Actions\Web\LogoutAction;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureSessionToken
{
    public function __construct(
        private readonly CheckSessionTokenTask $checkToken,
        private readonly LogoutAction $logout,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->checkToken->run($request->session()->get('oauth.token_id'), (int) $request->user()->getAuthIdentifier())) {
            $this->logout->run($request->session());

            return redirect()->route('login.form')->withErrors(['email' => 'Your session has expired. Please sign in again.']);
        }

        return $next($request);
    }
}
