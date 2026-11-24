<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\ListPublishedProjectsTask;
use App\Ship\Parents\Actions\Action;

final class ListPublishedProjectsAction extends Action
{
    public function __construct(private readonly ListPublishedProjectsTask $task)
    {
    }

    public function run(bool $featured = false): \Illuminate\Database\Eloquent\Collection
    {
        return $this->task->run($featured);
    }
}
