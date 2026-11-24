<?php

namespace App\Containers\AppSection\Authentication\Actions\Web;

use App\Containers\AppSection\Authentication\Actions\Api\WebClient\IssueTokenAction;
use App\Containers\AppSection\Authentication\Tasks\StoreSessionTokenTask;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Ship\Parents\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

final class LoginAction extends Action
{
    public function __construct(
        private readonly IssueTokenAction $issueToken,
        private readonly StoreSessionTokenTask $storeToken,
    ) {
    }

    public function run(string $email, string $password, bool $remember = false): RedirectResponse
    {
        $guard = Auth::guard('web');
        $credentials = [
            'email' => static fn (Builder $query): Builder => $query->whereRaw('lower(email) = lower(?)', [$email]),
            'password' => $password,
        ];
        if (!$guard->attempt($credentials, $remember)) {
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
        }
        if (!$guard->user()->isSuperAdmin()) {
            $guard->logout();

            return back()->withErrors(['email' => 'This account does not have administrator access.'])->onlyInput('email');
        }

        try {
            $token = $this->issueToken->run(UserCredential::create($email, $password));
        } catch (\Throwable $exception) {
            $guard->logout();
            report($exception);

            return back()->withErrors(['email' => 'Sign-in is temporarily unavailable. Please try again.'])->onlyInput('email');
        }

        $session = request()->session();
        $session->regenerate();
        $this->storeToken->run($session, $token);

        return redirect()->intended(route('admin.dashboard'));
    }
}
