<?php

namespace App\Containers\AppSection\Profile\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Tasks\Task;

final class FindProfileTask extends Task
{
    public function __construct(private readonly ProfileRepository $repository)
    {
    }

    public function run(): Profile
    {
        return $this->repository->profile();
    }
}
