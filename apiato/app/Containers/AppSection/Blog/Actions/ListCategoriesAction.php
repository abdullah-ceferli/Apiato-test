<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Tasks\ListCategoryTask;
use App\Ship\Parents\Actions\Action;

final class ListCategoriesAction extends Action
{
    public function __construct(private readonly ListCategoryTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
