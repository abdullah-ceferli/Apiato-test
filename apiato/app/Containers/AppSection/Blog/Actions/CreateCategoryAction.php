<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Tasks\CreateCategoryTask;
use App\Ship\Parents\Actions\Action;

final class CreateCategoryAction extends Action
{
    public function __construct(private readonly CreateCategoryTask $task)
    {
    }

    public function run(array $data): Category
    {
        return $this->task->run($data);
    }
}
