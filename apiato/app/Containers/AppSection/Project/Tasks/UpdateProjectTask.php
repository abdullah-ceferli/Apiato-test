<?php

namespace App\Containers\AppSection\Project\Tasks;

use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Tasks\Task;

final class UpdateProjectTask extends Task
{
    public function __construct(private readonly ProjectRepository $repository)
    {
    }

    public function run(int $id, array $data): Project
    {
        return $this->repository->update($data, $id);
    }
}
