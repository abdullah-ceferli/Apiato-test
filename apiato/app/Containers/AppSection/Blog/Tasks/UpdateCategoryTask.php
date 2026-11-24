<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\CategoryRepository;
use App\Containers\AppSection\Blog\Models\Category;
use App\Ship\Parents\Tasks\Task;

final class UpdateCategoryTask extends Task
{
    public function __construct(private readonly CategoryRepository $repository)
    {
    }

    public function run(int $id, array $data): Category
    {
        return $this->repository->update($data, $id)->refresh();
    }
}
