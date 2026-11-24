<?php

namespace App\Containers\AppSection\Profile\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Tasks\Task;

final class UpdateProfileTask extends Task
{
    public function __construct(private readonly ProfileRepository $repository)
    {
    }

    public function run(int $id, array $data): Profile
    {
        return $this->repository->update($data, $id)->refresh();
    }
}
