<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Resume\Tasks\CreateExperienceTask;
use App\Ship\Parents\Actions\Action;

final class CreateExperienceAction extends Action
{
    public function __construct(private readonly CreateExperienceTask $task)
    {
    }

    public function run(array $data): Experience
    {
        if ($data['is_current'] ?? false) {
            $data['ended_at'] = null;
        }
        return $this->task->run($data);
    }
}
