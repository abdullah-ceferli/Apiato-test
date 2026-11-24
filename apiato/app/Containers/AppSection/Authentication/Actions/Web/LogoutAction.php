<?php

namespace App\Containers\AppSection\Authentication\Actions\Web;

use App\Containers\AppSection\Authentication\Tasks\RevokePassportTokenTask;
use App\Ship\Parents\Actions\Action;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

final class LogoutAction extends Action
{
    public function __construct(private readonly RevokePassportTokenTask $revokeToken)
    {
    }

    public function run(Session $session): void
    {
        $this->revokeToken->run($session->get('oauth.token_id'));
        Auth::guard('web')->logout();
        $session->invalidate();
        $session->regenerateToken();
    }
}
