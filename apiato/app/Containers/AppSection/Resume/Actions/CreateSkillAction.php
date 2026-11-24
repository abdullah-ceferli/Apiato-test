<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Tasks\CreateSkillTask;
use App\Ship\Parents\Actions\Action;

final class CreateSkillAction extends Action
{
    public function __construct(private readonly CreateSkillTask $task)
    {
    }

    public function run(array $data): Skill
    {
        return $this->task->run($data);
    }
}
