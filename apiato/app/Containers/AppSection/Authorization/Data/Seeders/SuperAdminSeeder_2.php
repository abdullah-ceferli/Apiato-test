<?php

namespace App\Containers\AppSection\Authorization\Data\Seeders;

use App\Containers\AppSection\User\Actions\CreateAdminAction;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Seeders\Seeder;

final class SuperAdminSeeder_2 extends Seeder
{
    public function run(CreateAdminAction $action): void
    {
        $email = env('DEMO_ADMIN_EMAIL', 'admin@example.com');
        if (!User::where('email', $email)->exists()) {
            $action->run([
                'email' => $email,
                'password' => env('DEMO_ADMIN_PASSWORD', 'Admin12345!'),
                'name' => 'Abdullah Ceferli',
            ]);
        }
    }
}
