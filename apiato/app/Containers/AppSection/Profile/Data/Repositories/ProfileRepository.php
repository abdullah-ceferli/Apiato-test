<?php

namespace App\Containers\AppSection\Profile\Data\Repositories;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Repositories\Repository;

final class ProfileRepository extends Repository
{
    public function model(): string
    {
        return Profile::class;
    }

    public function profile(): Profile
    {
        return $this->getModel()->newQuery()->firstOrFail();
    }
}
