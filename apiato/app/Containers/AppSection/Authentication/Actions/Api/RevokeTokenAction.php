<?php

namespace App\Containers\AppSection\Authentication\Actions\Api;

use App\Containers\AppSection\Authentication\Tasks\RevokePassportTokenTask;
use App\Containers\AppSection\Authentication\Values\RefreshToken;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as ResponseCookie;

final class RevokeTokenAction extends Action
{
    public function __construct(private readonly RevokePassportTokenTask $revokeToken)
    {
    }

    public function run(?User $user): ResponseCookie
    {
        $this->revokeToken->run($user?->token()?->getKey());

        return Cookie::forget(RefreshToken::cookieName());
    }
}
