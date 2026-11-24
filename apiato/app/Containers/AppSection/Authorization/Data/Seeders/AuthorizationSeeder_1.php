<?php

namespace App\Containers\AppSection\Authorization\Data\Seeders;

use App\Containers\AppSection\Authorization\Enums\Role as RoleEnum;
use App\Containers\AppSection\Authorization\Models\Role;
use App\Ship\Parents\Seeders\Seeder;

final class AuthorizationSeeder_1 extends Seeder
{
    public function run(): void
    {
        foreach (array_keys(config('auth.guards')) as $guard) {
            Role::firstOrCreate(['name' => RoleEnum::SUPER_ADMIN->value, 'guard_name' => $guard], [
                'description' => 'Administrator',
                'display_name' => RoleEnum::SUPER_ADMIN->label(),
            ]);
        }
    }
}
