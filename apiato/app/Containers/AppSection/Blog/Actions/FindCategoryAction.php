<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Tasks\FindCategoryTask;
use App\Ship\Parents\Actions\Action;

final class FindCategoryAction extends Action
{
    public function __construct(private readonly FindCategoryTask $task)
    {
    }

    public function run(int $id): Category
    {
        return $this->task->run($id);
    }
}
