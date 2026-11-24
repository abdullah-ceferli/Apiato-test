<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Tasks\FindSkillTask;
use App\Ship\Parents\Actions\Action;

final class FindSkillAction extends Action
{
    public function __construct(private readonly FindSkillTask $task)
    {
    }

    public function run(int $id): Skill
    {
        return $this->task->run($id);
    }
}
