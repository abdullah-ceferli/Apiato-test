<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Tasks\UpdateSkillTask;
use App\Ship\Parents\Actions\Action;

final class UpdateSkillAction extends Action
{
    public function __construct(private readonly UpdateSkillTask $task)
    {
    }

    public function run(int $id, array $data): Skill
    {
        return $this->task->run($id, $data);
    }
}
