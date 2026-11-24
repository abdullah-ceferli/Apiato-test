<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\CategoryRepository;
use App\Ship\Parents\Tasks\Task;
use Illuminate\Database\Eloquent\Collection;

final class ListPublicCategoriesTask extends Task
{
    public function __construct(private readonly CategoryRepository $repository)
    {
    }

    public function run(): Collection
    {
        return $this->repository->publicCategories();
    }
}
