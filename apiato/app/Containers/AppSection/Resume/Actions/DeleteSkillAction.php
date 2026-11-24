<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Tasks\DeleteSkillTask;
use App\Ship\Parents\Actions\Action;

final class DeleteSkillAction extends Action
{
    public function __construct(private readonly DeleteSkillTask $task)
    {
    }

    public function run(int $id): bool
    {
        return $this->task->run($id);
    }
}
