<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Resume\Tasks\FindExperienceTask;
use App\Ship\Parents\Actions\Action;

final class FindExperienceAction extends Action
{
    public function __construct(private readonly FindExperienceTask $task)
    {
    }

    public function run(int $id): Experience
    {
        return $this->task->run($id);
    }
}
