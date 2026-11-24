<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\CategoryRepository;
use App\Ship\Parents\Tasks\Task;

final class CategoryHasPostsTask extends Task
{
    public function __construct(private readonly CategoryRepository $repository)
    {
    }

    public function run(int $id): bool
    {
        return $this->repository->hasPosts($id);
    }
}
