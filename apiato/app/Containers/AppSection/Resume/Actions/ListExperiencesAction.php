<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Resume\Tasks\ListExperienceTask;
use App\Ship\Parents\Actions\Action;

final class ListExperiencesAction extends Action
{
    public function __construct(private readonly ListExperienceTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
