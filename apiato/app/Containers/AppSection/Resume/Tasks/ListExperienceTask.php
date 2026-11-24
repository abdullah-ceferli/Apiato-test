<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ExperienceRepository;
use App\Containers\AppSection\Resume\Models\Experience;
use App\Ship\Parents\Tasks\Task;

final class ListExperienceTask extends Task
{
    public function __construct(private readonly ExperienceRepository $repository)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->listAdmin($filters);
    }
}
