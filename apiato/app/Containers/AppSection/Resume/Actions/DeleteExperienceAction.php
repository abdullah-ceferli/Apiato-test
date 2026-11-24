<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Resume\Tasks\DeleteExperienceTask;
use App\Ship\Parents\Actions\Action;

final class DeleteExperienceAction extends Action
{
    public function __construct(private readonly DeleteExperienceTask $task)
    {
    }

    public function run(int $id): bool
    {
        return $this->task->run($id);
    }
}
