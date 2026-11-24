<?php

namespace App\Containers\AppSection\Authentication\Tests\Functional\WEB;

use App\Containers\AppSection\Authentication\Data\Factories\ClientFactory;
use App\Containers\AppSection\Authentication\Tests\Functional\WebTestCase;
use App\Containers\AppSection\Authentication\UI\WEB\Controllers\LoginController;
use App\Containers\AppSection\Authorization\Data\Repositories\RoleRepository;
use App\Containers\AppSection\User\Models\User;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(LoginController::class)]
final class LoginTest extends WebTestCase
{
    public function testCanLoginWithAdminCredentials(): void
    {
        $user = User::factory()->createOne(['email' => 'gandalf@the.grey', 'password' => 'youShallNotPass']);
        app(RoleRepository::class)->makeSuperAdmin($user);
        ClientFactory::webClient();

        $this->post(action(LoginController::class), ['email' => $user->email, 'password' => 'youShallNotPass'])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('oauth.access_token');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function testRegularUserCannotEnterTheAdminPanel(): void
    {
        $user = User::factory()->createOne(['password' => 'youShallNotPass']);

        $this->from(route('login.form'))->post(action(LoginController::class), [
            'email' => $user->email, 'password' => 'youShallNotPass',
        ])->assertRedirect(route('login.form'))->assertSessionHasErrors('email');

        $this->assertGuest('web');
    }
}
