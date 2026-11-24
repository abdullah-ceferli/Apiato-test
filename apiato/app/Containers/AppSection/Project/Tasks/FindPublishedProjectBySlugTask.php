<?php

namespace App\Containers\AppSection\Project\Tasks;

use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Tasks\Task;

final class FindPublishedProjectBySlugTask extends Task
{
    public function __construct(private readonly ProjectRepository $repository)
    {
    }

    public function run(string $slug): Project
    {
        return $this->repository->publishedBySlug($slug);
    }
}
