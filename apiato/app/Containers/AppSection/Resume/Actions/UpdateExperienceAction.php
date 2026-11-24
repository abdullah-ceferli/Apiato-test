<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Resume\Tasks\UpdateExperienceTask;
use App\Ship\Parents\Actions\Action;

final class UpdateExperienceAction extends Action
{
    public function __construct(private readonly UpdateExperienceTask $task)
    {
    }

    public function run(int $id, array $data): Experience
    {
        if ($data['is_current'] ?? false) {
            $data['ended_at'] = null;
        }
        return $this->task->run($id, $data);
    }
}
