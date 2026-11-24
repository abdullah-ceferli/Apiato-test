<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\FindPublishedProjectBySlugTask;
use App\Ship\Parents\Actions\Action;

final class FindPublishedProjectBySlugAction extends Action
{
    public function __construct(private readonly FindPublishedProjectBySlugTask $task)
    {
    }

    public function run(string $slug): Project
    {
        return $this->task->run($slug);
    }
}
