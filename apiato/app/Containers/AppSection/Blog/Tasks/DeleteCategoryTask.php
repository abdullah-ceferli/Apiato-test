<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\CategoryRepository;
use App\Containers\AppSection\Blog\Models\Category;
use App\Ship\Parents\Tasks\Task;

final class DeleteCategoryTask extends Task
{
    public function __construct(private readonly CategoryRepository $repository)
    {
    }

    public function run(int $id): bool
    {
        return (bool) $this->repository->delete($id);
    }
}
