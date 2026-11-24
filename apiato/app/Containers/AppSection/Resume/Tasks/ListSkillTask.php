<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\SkillRepository;
use App\Containers\AppSection\Resume\Models\Skill;
use App\Ship\Parents\Tasks\Task;

final class ListSkillTask extends Task
{
    public function __construct(private readonly SkillRepository $repository)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->listAdmin($filters);
    }
}
