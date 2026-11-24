<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ExperienceRepository;
use App\Containers\AppSection\Resume\Models\Experience;
use App\Ship\Parents\Tasks\Task;

final class DeleteExperienceTask extends Task
{
    public function __construct(private readonly ExperienceRepository $repository)
    {
    }

    public function run(int $id): bool
    {
        return (bool) $this->repository->delete($id);
    }
}
