<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ExperienceRepository;
use App\Ship\Parents\Tasks\Task;
use Illuminate\Database\Eloquent\Collection;

final class ListOrderedExperiencesTask extends Task
{
    public function __construct(private readonly ExperienceRepository $repository)
    {
    }

    public function run(): Collection
    {
        return $this->repository->ordered();
    }
}
