<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\ListProjectsTask;
use App\Ship\Parents\Actions\Action;

final class ListProjectsAction extends Action
{
    public function __construct(private readonly ListProjectsTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
