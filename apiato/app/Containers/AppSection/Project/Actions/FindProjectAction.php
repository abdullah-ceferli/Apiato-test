<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\FindProjectTask;
use App\Ship\Parents\Actions\Action;

final class FindProjectAction extends Action
{
    public function __construct(private readonly FindProjectTask $task)
    {
    }

    public function run(int $id): Project
    {
        return $this->task->run($id);
    }
}
