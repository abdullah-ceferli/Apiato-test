<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Tasks\ListSkillTask;
use App\Ship\Parents\Actions\Action;

final class ListSkillsAction extends Action
{
    public function __construct(private readonly ListSkillTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
