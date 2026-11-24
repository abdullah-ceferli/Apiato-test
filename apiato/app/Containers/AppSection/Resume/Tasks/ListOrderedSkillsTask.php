<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\SkillRepository;
use App\Ship\Parents\Tasks\Task;
use Illuminate\Database\Eloquent\Collection;

final class ListOrderedSkillsTask extends Task
{
    public function __construct(private readonly SkillRepository $repository)
    {
    }

    public function run(): Collection
    {
        return $this->repository->ordered();
    }
}
